<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\PriceHistory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');
        $brands = Brand::pluck('id', 'name');

        // [sku, danh mục, hãng, tên, giá (VNĐ), tồn kho, grade, tỷ lệ, series, trạng thái]
        // SKU bắt đầu bằng mã hãng. Giá và tồn kho chỉ là DỮ LIỆU MẪU để phát triển/demo.
        // Dụng cụ và mô hình nhân vật không có grade, tỷ lệ, series.
        $items = [
            ['BAN-HG-UC-001', 'Gunpla HG', 'Bandai', 'HG 1/144 RX-78-2 Gundam (Revive)', 350000, 25, 'HG', '1/144', 'UC', 'Còn hàng'],
            ['BAN-HG-UC-002', 'Gunpla HG', 'Bandai', 'HG 1/144 Zaku II (Char Aznable)', 320000, 18, 'HG', '1/144', 'UC', 'Còn hàng'],
            ['BAN-HG-UC-003', 'Gunpla HG', 'Bandai', 'HG 1/144 Gundam Barbatos', 380000, 20, 'HG', '1/144', 'IBO', 'Còn hàng'],
            ['BAN-HG-SEED-001', 'Gunpla HG', 'Bandai', 'HG 1/144 Strike Freedom Gundam', 420000, 12, 'HG', '1/144', 'SEED', 'Còn hàng'],
            ['BAN-HG-00-001', 'Gunpla HG', 'Bandai', 'HG 1/144 00 Raiser', 450000, 8, 'HG', '1/144', '00', 'Còn hàng'],
            ['BAN-HG-WFM-001', 'Gunpla HG', 'Bandai', 'HG 1/144 Gundam Aerial', 400000, 30, 'HG', '1/144', 'Witch from Mercury', 'Còn hàng'],
            ['BAN-HG-UC-004', 'Gunpla HG', 'Bandai', 'HG 1/144 Gelgoog', 330000, 0, 'HG', '1/144', 'UC', 'Hết hàng'],
            ['BAN-RG-UC-001', 'Gunpla RG', 'Bandai', 'RG 1/144 RX-78-2 Gundam', 750000, 10, 'RG', '1/144', 'UC', 'Còn hàng'],
            ['BAN-RG-UC-002', 'Gunpla RG', 'Bandai', 'RG 1/144 Zaku II', 680000, 9, 'RG', '1/144', 'UC', 'Còn hàng'],
            ['BAN-RG-SEED-001', 'Gunpla RG', 'Bandai', 'RG 1/144 Strike Freedom Gundam', 950000, 6, 'RG', '1/144', 'SEED', 'Còn hàng'],
            ['BAN-RG-UC-003', 'Gunpla RG', 'Bandai', 'RG 1/144 Unicorn Gundam', 890000, 7, 'RG', '1/144', 'UC', 'Còn hàng'],
            ['BAN-MG-UC-001', 'Gunpla MG', 'Bandai', 'MG 1/100 RX-78-2 Gundam Ver.3.0', 1250000, 8, 'MG', '1/100', 'UC', 'Còn hàng'],
            ['BAN-MG-SEED-001', 'Gunpla MG', 'Bandai', 'MG 1/100 Freedom Gundam Ver.2.0', 1650000, 5, 'MG', '1/100', 'SEED', 'Còn hàng'],
            ['BAN-MG-UC-002', 'Gunpla MG', 'Bandai', 'MG 1/100 Sazabi Ver.Ka', 2450000, 3, 'MG', '1/100', 'UC', 'Còn hàng'],
            ['BAN-MG-00-001', 'Gunpla MG', 'Bandai', 'MG 1/100 Exia', 1100000, 6, 'MG', '1/100', '00', 'Còn hàng'],
            ['BAN-PG-UC-001', 'Gunpla PG', 'Bandai', 'PG 1/60 Unicorn Gundam', 5200000, 2, 'PG', '1/60', 'UC', 'Còn hàng'],
            ['BAN-PG-UC-002', 'Gunpla PG', 'Bandai', 'PG 1/60 RX-78-2 Gundam', 4800000, 2, 'PG', '1/60', 'UC', 'Còn hàng'],
            ['BAN-EG-UC-001', 'Gunpla EG', 'Bandai', 'EG 1/144 RX-78-2 Gundam', 180000, 40, 'EG', '1/144', 'UC', 'Còn hàng'],
            ['BAN-EG-SEED-001', 'Gunpla EG', 'Bandai', 'EG 1/144 Strike Gundam', 190000, 35, 'EG', '1/144', 'SEED', 'Còn hàng'],
            ['BAN-EG-UC-002', 'Gunpla EG', 'Bandai', 'EG 1/144 Zaku II', 170000, 15, 'EG', '1/144', 'UC', 'Ngừng kinh doanh'],
            ['DAB-MG-001', 'Gunpla MG', 'Daban', 'MG 1/100 Strike Freedom Gundam (Daban)', 790000, 10, 'MG', '1/100', 'SEED', 'Còn hàng'],
            ['SHS-MG-001', 'Gunpla MG', 'ShenShou model', 'MG 1/100 Hi-Nu Gundam (ShenShou)', 850000, 6, 'MG', '1/100', 'UC', 'Còn hàng'],
            ['SUP-PAINT-001', 'Top coat & sơn phủ', 'SUPA model', 'Sơn phủ mờ SUPA 20ml', 35000, 50, null, null, null, 'Còn hàng'],
            ['CHL-TOOL-001', 'Kìm cắt (Nipper)', 'ChangLong', 'Kìm cắt runner ChangLong', 120000, 25, null, null, null, 'Còn hàng'],
            ['GAO-GLUE-001', 'Keo dán', 'GaoGao', 'Keo dán mô hình GaoGao 20ml', 60000, 40, null, null, null, 'Còn hàng'],
            ['BAN-BASE-001', 'Action Base', 'Bandai', 'Action Base 1 (Clear)', 180000, 20, null, null, null, 'Còn hàng'],
            ['GAO-DISP-001', 'Display Box', 'GaoGao', 'Hộp trưng bày mô hình 1/100', 150000, 15, null, null, null, 'Còn hàng'],
            ['BAN-DB-001', 'Dragon Ball', 'Bandai', 'Figure-rise Standard Son Goku', 450000, 10, null, null, null, 'Còn hàng'],
            ['BAN-NGE-001', 'Neon Genesis Evangelion', 'Bandai', 'Mô hình Evangelion Unit-01', 520000, 8, null, null, null, 'Còn hàng'],
            ['BAN-30MS-001', '30MS', 'Bandai', '30MS Option Armor (mẫu)', 380000, 12, null, null, null, 'Còn hàng'],
        ];

        foreach ($items as [$sku, $categoryName, $brandName, $name, $price, $stock, $grade, $scale, $series, $status]) {
            // Giá nhập mẫu bằng 70% giá bán để thỏa quy tắc giá bán >= giá nhập
            $costPrice = round($price * 0.7);

            $product = Product::updateOrCreate(['sku' => $sku], [
                'category_id' => $categories[$categoryName],
                'brand_id' => $brands[$brandName],
                'name' => $name,
                'cost_price' => $costPrice,
                'price' => $price,
                'price_type' => 'Giá bán lẻ',
                'stock_quantity' => $stock,
                'grade' => $grade,
                'scale' => $scale,
                'series' => $series,
                'status' => $status,
            ]);

            if ($product->wasRecentlyCreated) {
                PriceHistory::create([
                    'product_sku' => $sku,
                    'user_id' => User::where('role', 'admin')->value('id'),
                    'old_cost_price' => null,
                    'cost_price' => $costPrice,
                    'old_price' => null,
                    'price' => $price,
                    'price_type' => 'Giá bán lẻ',
                    'note' => 'Thiết lập giá ban đầu (dữ liệu mẫu)',
                ]);
            }
        }

        // Sản phẩm nổi bật mẫu cho trang chủ (admin có thể đổi trong trang sửa sản phẩm)
        Product::whereIn('sku', ['BAN-MG-UC-002', 'BAN-PG-UC-001', 'BAN-MG-SEED-001', 'BAN-RG-SEED-001'])
            ->update(['is_featured' => true]);

        // Mô tả và phụ kiện đi kèm mẫu (chỉ điền khi chưa có nội dung)
        Product::where('sku', 'BAN-RG-UC-001')->whereNull('description')->update([
            'description' => 'Mẫu Real Grade tỷ lệ 1/144 với khung xương bên trong và cơ cấu khớp chi tiết, phù hợp cho người đã quen lắp Gunpla.',
            'accessories' => "Beam Rifle\nBeam Saber x2\nShield\nHyper Bazooka\nBộ bàn tay thay thế\nDecal nước",
        ]);
    }
}
