<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $items = json_decode(file_get_contents(__DIR__.'/data/demo-catalog.json'), true, flags: JSON_THROW_ON_ERROR);
        if (count($items) !== 30 || count(array_unique(array_column($items, 'sku'))) !== 30) {
            throw new RuntimeException('Danh sách demo phải có đúng 30 SKU khác nhau.');
        }

        $brand = Brand::where('code', 'BAN')->firstOrFail();
        $categories = Category::pluck('id', 'name');

        DB::transaction(function () use ($items, $brand, $categories) {
            foreach ($items as $item) {
                $image = 'images/products/demo-catalog/'.strtolower($item['sku']).'.'.$item['extension'];
                if (! is_file(public_path($image)) || ! isset($categories[$item['category']])) {
                    throw new RuntimeException("Thiếu ảnh hoặc danh mục cho {$item['sku']}.");
                }

                $product = Product::firstOrCreate(['sku' => $item['sku']], [
                    'category_id' => $categories[$item['category']],
                    'brand_id' => $brand->id,
                    'name' => $item['name'],
                    'cost_price' => $item['cost_price'],
                    'price' => $item['price'],
                    'price_type' => 'Giá bán lẻ',
                    'stock_quantity' => $item['stock'],
                    'grade' => $item['grade'] ?? null,
                    'scale' => $item['scale'] ?? null,
                    'series' => $item['series'] ?? null,
                    'status' => 'Còn hàng',
                    'image' => $image,
                ]);

                if ($product->wasRecentlyCreated) {
                    $product->images()->create(['path' => $image, 'sort_order' => 0]);
                    $product->priceHistories()->create([
                        'cost_price' => $product->cost_price,
                        'price' => $product->price,
                        'price_type' => $product->price_type,
                        'note' => 'Thiết lập giá ban đầu (dữ liệu demo)',
                    ]);
                }
            }

            Product::whereKey(['BAN-HG-TEST-01', 'BAN-HG-TEST-02'])
                ->update(['status' => 'Ngừng kinh doanh']);
        });
    }
}
