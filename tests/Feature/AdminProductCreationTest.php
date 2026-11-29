<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_product_with_a_normal_sale_price(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $brand = Brand::firstOrCreate(['code' => 'BAN'], ['name' => 'Bandai', 'sort_order' => 1]);
        $category = Category::firstOrCreate(['name' => 'Gunpla HG'], ['kind' => 'gunpla', 'sort_order' => 1]);

        $this->actingAs($admin)->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('name="price" min="1" step="any"', false);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'sku' => 'BAN-HG-TEST-001',
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'name' => 'Mô hình kiểm thử',
            'cost_price' => 250000,
            'price' => 350000,
            'price_type' => 'Giá bán lẻ',
            'stock_quantity' => 2,
            'scale' => '1/144',
            'series' => 'UC',
            'status' => 'Còn hàng',
        ])->assertRedirect(route('admin.products.index'))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', ['sku' => 'BAN-HG-TEST-001', 'price' => 350000]);
        $this->assertDatabaseHas('price_histories', ['product_sku' => 'BAN-HG-TEST-001']);
    }
}
