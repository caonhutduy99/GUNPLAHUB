{{-- Thanh danh mục: nút menu lớn + lối tắt nhanh theo dòng mô hình, dụng cụ, nhân vật --}}
@php
    $kinds = \App\Models\Category::KINDS;

    $findAsset = function(array $candidates): ?string {
        foreach ($candidates as $candidate) {
            $fullPath = public_path($candidate);
            if (file_exists($fullPath)) {
                return $candidate . '?v=' . filemtime($fullPath);
            }
        }
        return null;
    };

    $gradeDefs = [
        'HG' => 'High Grade 1/144',
        'RG' => 'Real Grade 1/144',
        'MG' => 'Master Grade 1/100',
        'PG' => 'Perfect Grade 1/60',
    ];

    $grades = [];
    foreach ($gradeDefs as $code => $label) {
        $lower = strtolower($code);
        $upper = strtoupper($code);
        $img = $findAsset([
            "images/grades/{$lower}.png",
            "images/grades/{$lower}.jpg",
            "images/grades/{$lower}.jpeg",
            "images/grades/{$lower}.webp",
            "images/grades/{$lower}.svg",
            "images/grades/{$upper}.png",
            "images/grades/{$upper}.jpg",
        ]);
        $grades[$code] = [
            'label' => $label,
            'img' => $img ? asset($img) : null,
        ];
    }

    $toolsImg = $findAsset([
        'images/categories/dsp.jpg',
        'images/categories/tools.png',
        'images/categories/tools.jpg',
        'images/categories/tools.webp',
    ]);

    $figureImg = $findAsset([
        'images/categories/miku resize.jpg',
        'images/categories/figure.webp',
        'images/categories/figure.png',
        'images/categories/figure.jpg',
        'images/categories/asuka.webp',
    ]);
@endphp
<div class="gh-catbar d-flex flex-wrap align-items-center gap-2 mb-4">
    {{-- Các danh mục dùng chung khung ảnh để giữ nguyên tỷ lệ ảnh gốc. --}}
    <div class="gh-category-tiles">
        @foreach($grades as $grade => $info)
            <a href="{{ route('products.index', ['grade' => $grade]) }}" class="gh-category-tile" aria-label="{{ $info['label'] }}">
                <span class="gh-category-image">
                    @if(!empty($info['img']))
                        <img src="{{ $info['img'] }}" alt="">
                    @else
                        <span class="fw-bold">{{ $grade }}</span>
                    @endif
                </span>
            </a>
        @endforeach
        <a href="{{ route('products.index', ['kind' => 'tools']) }}" class="gh-category-tile">
            <span class="gh-category-image">
                @if($toolsImg)<img src="{{ asset($toolsImg) }}" alt="">@else<x-icon name="settings" size="2rem" />@endif
            </span>
            <span class="gh-category-label">{{ $kinds['tools'] ?? 'Dụng cụ' }}</span>
        </a>
        <a href="{{ route('products.index', ['kind' => 'figures']) }}" class="gh-category-tile">
            <span class="gh-category-image">
                @if($figureImg)<img src="{{ asset($figureImg) }}" alt="">@else<x-icon name="user-round" size="2rem" />@endif
            </span>
            <span class="gh-category-label">{{ $kinds['figures'] ?? 'Mô hình nhân vật' }}</span>
        </a>
    </div>
</div>
