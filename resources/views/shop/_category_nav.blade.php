{{-- Thanh danh mục: nút menu lớn + lối tắt nhanh theo dòng mô hình, dụng cụ, nhân vật --}}
@php
    $kinds = \App\Models\Category::KINDS;
    $byKind = $categories->groupBy('kind');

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
        'images/categories/tools.png',
        'images/categories/tools.jpg',
        'images/categories/tools.webp',
    ]);

    $figureImg = $findAsset([
        'images/categories/figure.webp',
        'images/categories/figure.png',
        'images/categories/figure.jpg',
        'images/categories/asuka.webp',
    ]);
@endphp
<div class="gh-catbar d-flex flex-wrap align-items-center gap-2 mb-4">
    {{-- Menu danh mục --}}
    <div class="mega-wrap">
        <button class="btn btn-dark px-3 d-inline-flex align-items-center gap-2" type="button" aria-haspopup="true">
            <x-icon name="layout-grid" />
            <span>Danh mục sản phẩm</span>
            <x-icon name="chevron-down" size="0.8rem" />
        </button>
        <div class="mega-panel">
            <ul class="mega-left list-unstyled mb-0">
                <li>
                    <a href="{{ route('home') }}"><x-icon name="house" class="text-muted" /> Trang chủ</a>
                </li>

                {{-- Gundam / Mecha --}}
                <li class="has-sub">
                    <a href="{{ route('products.index', ['kind' => 'gunpla']) }}">
                        <x-icon name="box" class="text-muted" /> {{ $kinds['gunpla'] }}
                        <x-icon name="chevron-right" size="0.8rem" class="ms-auto text-muted" />
                    </a>
                    <div class="mega-sub">
                        <div>
                            <h6>Dòng mô hình Gundam</h6>
                            @foreach($byKind->get('gunpla', collect()) as $category)
                                <a href="{{ route('products.index', ['category_id' => [$category->id]]) }}">{{ $category->short_name }}</a>
                            @endforeach
                        </div>
                        <div>
                            <h6>Thương hiệu</h6>
                            @foreach($brands as $brand)
                                <a href="{{ route('products.index', ['brand_id' => [$brand->id]]) }}">{{ $brand->name }}</a>
                            @endforeach
                        </div>
                    </div>
                </li>

                {{-- Dụng cụ --}}
                <li class="has-sub">
                    <a href="{{ route('products.index', ['kind' => 'tools']) }}">
                        <x-icon name="settings" class="text-muted" /> {{ $kinds['tools'] }}
                        <x-icon name="chevron-right" size="0.8rem" class="ms-auto text-muted" />
                    </a>
                    <div class="mega-sub mega-sub--narrow">
                        <div>
                            <h6>{{ $kinds['tools'] }}</h6>
                            @foreach($byKind->get('tools', collect()) as $category)
                                <a href="{{ route('products.index', ['category_id' => [$category->id]]) }}">{{ $category->short_name }}</a>
                            @endforeach
                            <a class="mega-all" href="{{ route('products.index', ['kind' => 'tools']) }}">Xem tất cả dụng cụ</a>
                        </div>
                    </div>
                </li>

                {{-- Mô hình nhân vật --}}
                <li class="has-sub">
                    <a href="{{ route('products.index', ['kind' => 'figures']) }}">
                        <x-icon name="user-round" class="text-muted" /> {{ $kinds['figures'] }}
                        <x-icon name="chevron-right" size="0.8rem" class="ms-auto text-muted" />
                    </a>
                    <div class="mega-sub mega-sub--narrow">
                        <div>
                            <h6>{{ $kinds['figures'] }}</h6>
                            @foreach($byKind->get('figures', collect()) as $category)
                                <a href="{{ route('products.index', ['category_id' => [$category->id]]) }}">{{ $category->short_name }}</a>
                            @endforeach
                            <a class="mega-all" href="{{ route('products.index', ['kind' => 'figures']) }}">Xem tất cả mô hình nhân vật</a>
                        </div>
                    </div>
                </li>

                <li>
                    <a href="{{ route('products.index') }}"><x-icon name="tag" class="text-muted" /> Tất cả sản phẩm</a>
                </li>
                <li>
                    <a href="{{ route('contact') }}"><x-icon name="mail" class="text-muted" /> Hỗ trợ &amp; Liên hệ</a>
                </li>
            </ul>
        </div>
    </div>

    {{-- Lối tắt: logo các dòng Gunpla của Bandai Hobby --}}
    @foreach($grades as $grade => $info)
        <a href="{{ route('products.index', ['grade' => $grade]) }}" class="grade-chip" title="{{ $info['label'] }}" aria-label="{{ $info['label'] }}">
            @if(!empty($info['img']))
                <img src="{{ $info['img'] }}" alt="{{ $grade }}" height="34">
            @else
                <span class="fw-bold">{{ $grade }}</span>
            @endif
        </a>
    @endforeach

    {{-- Lối tắt: dụng cụ, mô hình nhân vật --}}
    <a href="{{ route('products.index', ['kind' => 'tools']) }}" class="kind-chip">
        <span class="chip-art">
            @if($toolsImg)
                <img src="{{ asset($toolsImg) }}" alt="" height="30">
            @else
                <x-icon name="settings" size="1.2rem" class="text-accent" />
            @endif
        </span>
        <span>{{ $kinds['tools'] ?? 'Dụng cụ' }}</span>
    </a>
    <a href="{{ route('products.index', ['kind' => 'figures']) }}" class="kind-chip">
        <span class="chip-art">
            @if($figureImg)
                <img src="{{ asset($figureImg) }}" alt="" height="30">
            @else
                <x-icon name="user-round" size="1.3rem" class="text-accent" />
            @endif
        </span>
        <span>{{ $kinds['figures'] ?? 'Mô hình nhân vật' }}</span>
    </a>
</div>
