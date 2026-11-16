@php
    $kinds = \App\Models\Category::KINDS;
    $menuByKind = $menuCategories->groupBy('kind');
    $gradeScales = ['EG' => '1/144', 'HG' => '1/144', 'RG' => '1/144', 'MG' => '1/100', 'PG' => '1/60'];
@endphp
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
                            @foreach($menuByKind->get('gunpla', collect()) as $category)
                                <a href="{{ route('products.index', ['category_id' => [$category->id]]) }}">{{ $category->short_name }}@if(isset($gradeScales[$category->short_name])) ({{ $gradeScales[$category->short_name] }})@endif</a>
                            @endforeach
                            <a class="mega-all" href="{{ route('products.index', ['kind' => 'gunpla']) }}">Xem tất cả Gundam / Mecha</a>
                        </div>
                        <div>
                            <h6>Thương hiệu</h6>
                            @foreach($menuBrands as $brand)
                                <a href="{{ route('products.index', ['brand_id' => [$brand->id]]) }}">{{ $brand->name }}</a>
                            @endforeach
                        </div>
                    </div>
                </li>

                {{-- Dụng cụ --}}
                <li class="has-sub">
                    <a href="{{ route('products.index', ['kind' => 'tools']) }}">
                        <x-icon name="toolbox" class="text-muted" /> {{ $kinds['tools'] }}
                        <x-icon name="chevron-right" size="0.8rem" class="ms-auto text-muted" />
                    </a>
                    <div class="mega-sub mega-sub--narrow">
                        <div>
                            <h6>{{ $kinds['tools'] }}</h6>
                            @foreach($menuByKind->get('tools', collect()) as $category)
                                <a href="{{ route('products.index', ['category_id' => [$category->id]]) }}">{{ $category->short_name }}</a>
                            @endforeach
                            <a class="mega-all" href="{{ route('products.index', ['kind' => 'tools']) }}">Xem tất cả dụng cụ</a>
                        </div>
                    </div>
                </li>

                {{-- Mô hình nhân vật --}}
                <li class="has-sub">
                    <a href="{{ route('products.index', ['kind' => 'figures']) }}">
                        <x-icon name="person-standing" class="text-muted" /> {{ $kinds['figures'] }}
                        <x-icon name="chevron-right" size="0.8rem" class="ms-auto text-muted" />
                    </a>
                    <div class="mega-sub mega-sub--narrow">
                        <div>
                            <h6>{{ $kinds['figures'] }}</h6>
                            @foreach($menuByKind->get('figures', collect()) as $category)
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

