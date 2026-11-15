<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_creates_tool_and_figure_categories(): void
    {
        $this->assertDatabaseHas('categories', ['name' => 'Kìm cắt (Nipper)', 'kind' => 'tools']);
        $this->assertDatabaseHas('categories', ['name' => 'Action Base', 'kind' => 'tools']);
        $this->assertDatabaseHas('categories', ['name' => 'Neon Genesis Evangelion', 'kind' => 'figures']);
        $this->assertDatabaseHas('categories', ['name' => 'Suyata Model', 'kind' => 'figures']);
    }

    public function test_home_page_shows_the_three_product_sections(): void
    {
        $this->makeProduct('BAN-HG-HOME-001', 'Gunpla HG', 'HG', featured: true);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Sản phẩm nổi bật')
            ->assertSee('Hàng mới về (New Arrival)')
            ->assertSee('Bán chạy (Best Seller)')
            ->assertSee('Xem tất cả');
    }

    public function test_featured_section_only_lists_flagged_products_when_any_exist(): void
    {
        $this->makeProduct('BAN-HG-FEAT-001', 'Gunpla HG', 'HG', featured: true, name: 'Sản phẩm được đánh dấu nổi bật');

        $this->get(route('products.index', ['featured' => 1]))
            ->assertOk()
            ->assertSee('Sản phẩm được đánh dấu nổi bật');

        $this->makeProduct('BAN-HG-FEAT-002', 'Gunpla HG', 'HG', featured: false, name: 'Sản phẩm bình thường');

        $this->get(route('products.index', ['featured' => 1]))
            ->assertOk()
            ->assertDontSee('Sản phẩm bình thường');
    }

    public function test_shop_can_be_filtered_by_grade_and_by_category_kind(): void
    {
        $this->makeProduct('BAN-HG-FLT-001', 'Gunpla HG', 'HG', name: 'Mô hình lọc HG');
        $this->makeProduct('BAN-MG-FLT-001', 'Gunpla MG', 'MG', name: 'Mô hình lọc MG');
        $this->makeProduct('GAO-TOOL-FLT-001', 'Kìm cắt (Nipper)', null, name: 'Kìm cắt lọc thử', brandCode: 'GAO');

        $this->get(route('products.index', ['grade' => 'HG']))
            ->assertSee('Mô hình lọc HG')
            ->assertDontSee('Mô hình lọc MG')
            ->assertDontSee('Kìm cắt lọc thử');

        $this->get(route('products.index', ['kind' => 'tools']))
            ->assertSee('Kìm cắt lọc thử')
            ->assertDontSee('Mô hình lọc HG');
    }

    public function test_product_page_lists_the_accessories_entered_by_admin(): void
    {
        $product = $this->makeProduct('BAN-RG-ACC-001', 'Gunpla RG', 'RG');
        $product->update([
            'description' => 'Mô tả thử nghiệm của sản phẩm.',
            'accessories' => "Beam Rifle\n- Shield\n\nBeam Saber x2",
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Mô tả sản phẩm')
            ->assertSee('Phụ kiện đi kèm')
            ->assertSee('Beam Rifle')
            ->assertSee('Shield')
            ->assertSee('Beam Saber x2');

        $this->assertSame(['Beam Rifle', 'Shield', 'Beam Saber x2'], $product->fresh()->accessory_list);
    }

    public function test_product_page_hides_the_description_section_when_empty(): void
    {
        $product = $this->makeProduct('BAN-HG-EMPTY-001', 'Gunpla HG', 'HG');

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertDontSee('Phụ kiện đi kèm');
    }

    private function makeProduct(
        string $sku,
        string $categoryName,
        ?string $grade,
        bool $featured = false,
        string $name = 'Sản phẩm kiểm thử',
        string $brandCode = 'BAN',
    ): Product {
        $category = Category::firstOrCreate(['name' => $categoryName], [
            'kind' => str_starts_with($categoryName, 'Gunpla') ? 'gunpla' : 'tools',
            'sort_order' => 1,
        ]);
        $brand = Brand::firstOrCreate(['code' => $brandCode], ['name' => $brandCode, 'sort_order' => 1]);

        return Product::create([
            'sku' => $sku,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => $name,
            'cost_price' => 100000,
            'price' => 150000,
            'price_type' => 'Giá bán lẻ',
            'stock_quantity' => 5,
            'grade' => $grade,
            'scale' => $grade ? '1/144' : null,
            'series' => $grade ? 'TEST' : null,
            'status' => 'Còn hàng',
            'is_featured' => $featured,
        ]);
    }
}
