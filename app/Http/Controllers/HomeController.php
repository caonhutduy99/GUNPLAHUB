<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Support\ProductQuery;
use Illuminate\Database\Eloquent\Builder;

class HomeController extends Controller
{
    /** Số sản phẩm hiển thị ở mỗi khối trên trang chủ */
    private const SECTION_SIZE = 4;

    public function index()
    {
        // Sản phẩm khách có thể nhìn thấy (không gồm Ngừng kinh doanh)
        $visible = fn (): Builder => Product::with(['category', 'brand', 'images'])->where('status', '!=', 'Ngừng kinh doanh');

        // Nổi bật: sản phẩm admin đã đánh dấu. Chưa đánh dấu sản phẩm nào thì lấy các sản phẩm giá cao còn hàng.
        $featured = $visible()->where('is_featured', true)->latest()->take(self::SECTION_SIZE)->get();
        if ($featured->isEmpty()) {
            $featured = $visible()->where('status', 'Còn hàng')->orderByDesc('price')->take(self::SECTION_SIZE)->get();
        }

        $newArrivals = $visible()->latest()->orderBy('sku')->take(self::SECTION_SIZE)->get();

        $bestSellerQuery = $visible();
        ProductQuery::applySort($bestSellerQuery, 'bestseller');
        $bestSellers = $bestSellerQuery->take(self::SECTION_SIZE)->get();

        return view('home', [
            'featured' => $featured,
            'newArrivals' => $newArrivals,
            'bestSellers' => $bestSellers,
            'categories' => Category::ordered()->get(),
            'brands' => Brand::ordered()->get(),
        ]);
    }
}
