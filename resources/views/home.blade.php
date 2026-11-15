@extends('layouts.app')
@section('title', 'GunplaHub - Cửa hàng mô hình Gunpla chính hãng')
@section('content')
<h1 class="visually-hidden">GunplaHub - Cửa hàng mô hình Gunpla chính hãng</h1>

{{-- Banner --}}
@php
    $findBanner = function(array $files): ?string {
        foreach ($files as $file) {
            $full = public_path($file);
            if (file_exists($full)) {
                return $file . '?v=' . filemtime($full);
            }
        }
        return null;
    };
    $bannerFull = $findBanner([
        'images/hero/home.jpg',
        'images/banner/home.jpg',
    ]);
    $bannerMobile = $findBanner([
        'images/hero/home-900.jpg',
        'images/banner/home-900.jpg',
    ]);
@endphp

@if($bannerFull)
<a href="{{ route('products.index') }}" class="gh-hero-banner gh-banner mb-3" aria-label="Xem tất cả sản phẩm">
    <img src="{{ asset($bannerFull) }}"
         @if($bannerMobile)
         srcset="{{ asset($bannerMobile) }} 900w, {{ asset($bannerFull) }} 1672w"
         @endif
         sizes="(max-width: 1200px) 100vw, 1140px"
         width="1672" height="941" fetchpriority="high"
         alt="Bộ sưu tập Gunpla theo cấp độ HG, RG, MG, PG và các dòng Unicorn, SEED, 00, Wing, Iron-Blooded Orphans">
</a>
@endif

{{-- Danh mục và lối tắt --}}
@include('shop._category_nav')

{{-- Các khối sản phẩm: mỗi khối có nút "Xem tất cả" dẫn sang trang cửa hàng đã lọc/sắp xếp sẵn --}}
@php
    $sections = [
        ['title' => 'Sản phẩm nổi bật', 'products' => $featured, 'href' => route('products.index', ['featured' => 1])],
        ['title' => 'Hàng mới về (New Arrival)', 'products' => $newArrivals, 'href' => route('products.index', ['sort' => 'newest'])],
        ['title' => 'Bán chạy (Best Seller)', 'products' => $bestSellers, 'href' => route('products.index', ['sort' => 'bestseller'])],
    ];
@endphp
@foreach($sections as $section)
    @continue($section['products']->isEmpty())
    <section class="gh-section mb-5">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
            <h2 class="gh-section-title mb-0">{{ $section['title'] }}</h2>
            <a href="{{ $section['href'] }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                Xem tất cả <x-icon name="arrow-right" />
            </a>
        </div>
        <div class="row g-3">
            @foreach($section['products'] as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    @include('shop._card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </section>
@endforeach
@endsection
