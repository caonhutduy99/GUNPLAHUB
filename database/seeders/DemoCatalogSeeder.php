<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\InventoryHistory;
use App\Models\PriceHistory;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Nạp 30 sản phẩm mẫu kèm ảnh từ database/seeders/data/demo-catalog.json.
 * Ảnh nằm sẵn trong public/images/products/demo-catalog/.
 * Có thể chạy lại nhiều lần (updateOrCreate), không tạo trùng.
 *
 * Chạy riêng:  php artisan db:seed --class=DemoCatalogSeeder
 */
class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('seeders/data/demo-catalog.json');
        if (! File::exists($file)) {
            $this->command?->warn('Không tìm thấy demo-catalog.json, bỏ qua.');
            return;
        }

        $items = json_decode(File::get($file), true) ?: [];
        $categories = Category::pluck('id', 'name');
        $bandaiId = Brand::where('code', 'BAN')->value('id') ?? Brand::where('name', 'Bandai')->value('id');
        $adminId = User::where('role', 'admin')->value('id');

        $created = 0;
        foreach ($items as $item) {
            $categoryId = $categories[$item['category']] ?? null;
            if (! $categoryId) {
                $this->command?->warn("Bỏ qua {$item['sku']}: chưa có danh mục {$item['category']}.");
                continue;
            }

            $path = 'images/products/demo-catalog/'.strtolower($item['sku']).'.'.$item['extension'];
            $hasImage = File::exists(public_path($path));

            $product = Product::updateOrCreate(['sku' => $item['sku']], [
                'category_id' => $categoryId,
                'brand_id' => $bandaiId,
                'name' => $item['name'],
                'cost_price' => $item['cost_price'],
                'price' => $item['price'],
                'price_type' => 'Giá bán lẻ',
                'stock_quantity' => $item['stock'],
                'grade' => $item['grade'] ?? null,
                'scale' => $item['scale'] ?? null,
                'series' => $item['series'] ?? null,
                'status' => $item['stock'] > 0 ? 'Còn hàng' : 'Hết hàng',
                'image' => $hasImage ? $path : null,
            ]);

            if (blank($product->description)) {
                $product->update(['description' => $this->describe($item)]);
            }

            if ($hasImage) {
                ProductImage::firstOrCreate(
                    ['product_sku' => $product->sku, 'path' => $path],
                    ['sort_order' => 0]
                );
            }

            if ($product->wasRecentlyCreated) {
                $created++;
                PriceHistory::create([
                    'product_sku' => $product->sku,
                    'user_id' => $adminId,
                    'old_cost_price' => null,
                    'cost_price' => $item['cost_price'],
                    'old_price' => null,
                    'price' => $item['price'],
                    'price_type' => 'Giá bán lẻ',
                    'note' => 'Thiết lập giá ban đầu (dữ liệu mẫu)',
                ]);
            }
        }

        // Sản phẩm nổi bật cho trang chủ: chọn các sản phẩm đã có ảnh.
        $featured = ['BAN-PG-DEMO-024', 'BAN-PG-DEMO-025', 'BAN-MG-DEMO-021', 'BAN-RG-DEMO-017'];
        if (Product::whereIn('sku', $featured)->count() === count($featured)) {
            Product::where('is_featured', true)->update(['is_featured' => false]);
            Product::whereIn('sku', $featured)->update(['is_featured' => true]);
        }

        // Ghi lịch sử "tồn kho ban đầu" cho sản phẩm chưa có lịch sử nào,
        // để trang Lịch sử tồn kho và báo cáo có dữ liệu.
        Product::where('stock_quantity', '>', 0)
            ->whereNotIn('sku', InventoryHistory::select('product_sku'))
            ->get()
            ->each(function (Product $product) use ($adminId) {
                InventoryHistory::create([
                    'product_sku' => $product->sku,
                    'user_id' => $adminId,
                    'type' => InventoryHistory::INITIAL,
                    'old_stock' => 0,
                    'new_stock' => $product->stock_quantity,
                    'quantity' => $product->stock_quantity,
                    'note' => 'Tồn kho ban đầu (dữ liệu mẫu)',
                ]);
            });

        $this->command?->info("Đã nạp danh mục mẫu: {$created} sản phẩm mới, tổng ".count($items).' sản phẩm trong tệp.');
    }

    private function describe(array $item): string
    {
        $base = match ($item['grade'] ?? null) {
            'HG' => 'Mô hình High Grade (HG) tỷ lệ 1/144, thiết kế dễ lắp ráp, phù hợp cho cả người mới bắt đầu và người sưu tầm.',
            'RG' => 'Mô hình Real Grade (RG) tỷ lệ 1/144 có khung xương bên trong và độ chi tiết cao trong kích thước nhỏ gọn.',
            'MG' => 'Mô hình Master Grade (MG) tỷ lệ 1/100 có khung xương bên trong và cơ cấu khớp chi tiết, cho độ hoàn thiện cao khi lắp ráp.',
            'PG' => 'Mô hình Perfect Grade (PG) tỷ lệ 1/60, dòng cao cấp của Gunpla với kích thước lớn và cấu tạo phức tạp, dành cho người chơi có kinh nghiệm.',
            default => match (true) {
                str_contains($item['category'], '30MS') => 'Mô hình 30 Minutes Missions (30MS) tỷ lệ 1/144, có thể tùy biến bằng các bộ phận thay thế.',
                str_contains($item['category'], 'Action Base') => 'Đế trưng bày giúp dựng và cố định mô hình ở các tư thế động.',
                default => 'Sản phẩm chính hãng Bandai.',
            },
        };

        if (! empty($item['series'])) {
            $base .= ' Thuộc dòng '.$item['series'].'.';
        }

        return $base;
    }
}
