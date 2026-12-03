@extends('layouts.app')

@section('title', 'Lịch sử tồn kho - GunplaHub')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<style>
    /* Ô chọn sản phẩm có tìm kiếm (Tom Select) theo token của GunplaHub */
    .ts-wrapper.form-select, .ts-wrapper.form-control { border: 0 !important; background: none !important; box-shadow: none !important; padding: 0 !important; }
    .ts-control, .ts-wrapper.single .ts-control {
        background: var(--gh-surface); color: var(--gh-ink); border: 1px solid var(--gh-line-strong);
        border-radius: var(--gh-r); min-height: 38px; padding: .38rem .75rem; box-shadow: none;
    }
    .ts-control input, .ts-control .item { color: var(--gh-ink); }
    .ts-control input::placeholder { color: var(--gh-muted); }
    .ts-wrapper.focus .ts-control { border-color: var(--gh-accent); box-shadow: 0 0 0 3px rgba(var(--gh-accent-rgb), .22); }
    .ts-wrapper.is-invalid .ts-control { border-color: var(--gh-danger); }
    .ts-dropdown {
        background: var(--gh-surface); color: var(--gh-ink); border: 1px solid var(--gh-line-strong);
        border-radius: var(--gh-r); margin-top: 4px; z-index: 2000;
    }
    .ts-dropdown .option { padding: .5rem .75rem; }
    .ts-dropdown .active { background: var(--gh-accent-soft); color: var(--gh-accent); }
    .ts-dropdown .no-results { color: var(--gh-muted); padding: .6rem .75rem; }
    .ts-dropdown .ts-sku { font-weight: 600; margin-right: .4rem; }
    .ts-dropdown .ts-stock { float: right; color: var(--gh-muted); font-size: .8rem; font-variant-numeric: tabular-nums; }
    .ts-wrapper.single .ts-control .ts-sku { font-weight: 600; margin-right: .4rem; }
    .ts-wrapper.single .ts-control .ts-stock { display: none; }
    .ts-wrapper .clear-button { color: var(--gh-muted); }
    .inv-tabs { border-bottom: 1px solid var(--gh-line); gap: .25rem; padding: 0 1rem; }
    .inv-tabs .nav-link {
        color: var(--gh-ink-2); border: 0; border-bottom: 2px solid transparent;
        border-radius: 0; padding: .85rem 1rem; font-weight: 500; margin-bottom: -1px;
    }
    .inv-tabs .nav-link:hover { color: var(--gh-ink); }
    .inv-tabs .nav-link.active { color: var(--gh-accent); border-bottom-color: var(--gh-accent); font-weight: 600; background: transparent; }
    .inv-hint {
        min-height: 2.6rem; display: flex; align-items: center; gap: .5rem; flex-wrap: wrap;
        padding: .45rem .75rem; border: 1px dashed var(--gh-line-strong); border-radius: var(--gh-r);
        background: var(--gh-surface-2); color: var(--gh-ink-2); font-size: .88rem;
    }
    .inv-hint b { color: var(--gh-ink); font-variant-numeric: tabular-nums; }
    .inv-num { font-variant-numeric: tabular-nums; text-align: right; white-space: nowrap; }
    .inv-type { display: inline-block; padding: .2rem .55rem; border-radius: 999px; font-size: .78rem; font-weight: 600; white-space: nowrap; border: 1px solid transparent; }
    .inv-type--import  { background: var(--gh-success-soft); color: var(--gh-success); border-color: var(--gh-success-line); }
    .inv-type--export  { background: var(--gh-warning-soft); color: var(--gh-warning); border-color: var(--gh-warning-line); }
    .inv-type--adjust  { background: var(--gh-accent-soft);  color: var(--gh-accent);  border-color: var(--gh-accent-line); }
    .inv-type--initial { background: var(--gh-surface-2);    color: var(--gh-ink-2);   border-color: var(--gh-line-strong); }
    .inv-delta { font-weight: 700; }
    .inv-delta--up { color: var(--gh-success); }
    .inv-delta--down { color: var(--gh-danger); }
    .inv-delta--zero { color: var(--gh-muted); }
    .inv-note { max-width: 280px; }
    .inv-empty { padding: 2.5rem 1rem; text-align: center; color: var(--gh-muted); }
    .inv-empty .gh-icon { --gh-icon-size: 2rem; display: block; margin: 0 auto .5rem; opacity: .6; }
</style>
@endpush

@section('content')
@php
    // Giữ đúng tab khi form bị lỗi validate
    $adjustActive = old('new_stock') !== null || $errors->has('new_stock');
    $hasFilter = request()->filled('product_sku') || request()->filled('type');
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h3 class="mb-0">Lịch sử tồn kho</h3>
    <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.reports.inventory') }}">
        <x-icon name="box" class="me-1" />Xem báo cáo tồn kho
    </a>
</div>

{{-- Thao tác kho: gộp 2 form vào 1 thẻ, mỗi lần chỉ hiện 1 form --}}
<div class="card mb-4">
    <ul class="nav inv-tabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $adjustActive ? '' : 'active' }}" id="tab-import" data-bs-toggle="tab" data-bs-target="#pane-import" type="button" role="tab" aria-controls="pane-import" aria-selected="{{ $adjustActive ? 'false' : 'true' }}">
                <x-icon name="plus" class="me-1" />Nhập kho
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $adjustActive ? 'active' : '' }}" id="tab-adjust" data-bs-toggle="tab" data-bs-target="#pane-adjust" type="button" role="tab" aria-controls="pane-adjust" aria-selected="{{ $adjustActive ? 'true' : 'false' }}">
                <x-icon name="refresh-cw" class="me-1" />Điều chỉnh / kiểm kê
            </button>
        </li>
    </ul>

    <div class="card-body tab-content">
        {{-- Nhập kho --}}
        <div class="tab-pane fade {{ $adjustActive ? '' : 'show active' }}" id="pane-import" role="tabpanel" aria-labelledby="tab-import" tabindex="0">
            <form method="POST" action="{{ route('admin.inventory.import') }}" class="row g-3 inv-form" data-mode="import">
                @csrf
                <div class="col-md-6">
                    <label for="imp-sku" class="form-label">Sản phẩm</label>
                    <select id="imp-sku" name="product_sku" class="form-select inv-sku @error('product_sku') {{ $adjustActive ? '' : 'is-invalid' }} @enderror" required>
                        <option value="">Chọn sản phẩm</option>
                        @foreach($products as $product)
                            <option value="{{ $product->sku }}" data-stock="{{ $product->stock_quantity }}" @selected(!$adjustActive && old('product_sku') === $product->sku)>{{ $product->sku }} - {{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-6">
                    <label for="imp-qty" class="form-label">Số lượng nhập</label>
                    <input id="imp-qty" type="number" name="quantity" min="1" max="100000" inputmode="numeric" class="form-control inv-qty @error('quantity') is-invalid @enderror" value="{{ $adjustActive ? '' : old('quantity') }}" required>
                    @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 col-6">
                    <label for="imp-supplier" class="form-label">Nhà cung cấp <span class="text-muted fw-normal">(tuỳ chọn)</span></label>
                    <input id="imp-supplier" name="supplier" class="form-control" maxlength="255" value="{{ $adjustActive ? '' : old('supplier') }}">
                </div>
                <div class="col-md-9">
                    <label for="imp-note" class="form-label">Ghi chú <span class="text-muted fw-normal">(tuỳ chọn)</span></label>
                    <input id="imp-note" name="note" class="form-control" maxlength="255" placeholder="Ví dụ: Hàng về đợt 3, số phiếu nhập…" value="{{ $adjustActive ? '' : old('note') }}">
                </div>
                <div class="col-md-3 d-grid align-self-end">
                    <button class="btn btn-primary"><x-icon name="plus" class="me-1" />Nhập kho</button>
                </div>
                <div class="col-12"><div class="inv-hint" data-hint aria-live="polite">Chọn sản phẩm để xem tồn kho hiện tại.</div></div>
            </form>
        </div>

        {{-- Điều chỉnh / kiểm kê --}}
        <div class="tab-pane fade {{ $adjustActive ? 'show active' : '' }}" id="pane-adjust" role="tabpanel" aria-labelledby="tab-adjust" tabindex="0">
            <form method="POST" action="{{ route('admin.inventory.adjust') }}" class="row g-3 inv-form" data-mode="adjust">
                @csrf
                <div class="col-md-6">
                    <label for="adj-sku" class="form-label">Sản phẩm</label>
                    <select id="adj-sku" name="product_sku" class="form-select inv-sku @error('product_sku') {{ $adjustActive ? 'is-invalid' : '' }} @enderror" required>
                        <option value="">Chọn sản phẩm</option>
                        @foreach($products as $product)
                            <option value="{{ $product->sku }}" data-stock="{{ $product->stock_quantity }}" @selected($adjustActive && old('product_sku') === $product->sku)>{{ $product->sku }} - {{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-6">
                    <label for="adj-stock" class="form-label">Tồn kho mới</label>
                    <input id="adj-stock" type="number" name="new_stock" min="0" max="100000" inputmode="numeric" class="form-control inv-qty @error('new_stock') is-invalid @enderror" value="{{ $adjustActive ? old('new_stock') : '' }}" required>
                    @error('new_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 col-6">
                    <label for="adj-note" class="form-label">Lý do điều chỉnh</label>
                    <input id="adj-note" name="note" class="form-control @error('note') {{ $adjustActive ? 'is-invalid' : '' }} @enderror" maxlength="255" placeholder="Ví dụ: Kiểm kê cuối tháng" value="{{ $adjustActive ? old('note') : '' }}" required>
                    @if($adjustActive)@error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror @endif
                </div>
                <div class="col-md-9"><div class="inv-hint" data-hint aria-live="polite">Chọn sản phẩm để xem tồn kho hiện tại.</div></div>
                <div class="col-md-3 d-grid">
                    <button class="btn btn-warning"><x-icon name="save" class="me-1" />Lưu điều chỉnh</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Bộ lọc --}}
<form method="GET" class="card mb-3">
    <div class="card-body py-3">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label for="f-sku" class="form-label">Sản phẩm</label>
                <select id="f-sku" name="product_sku" class="form-select">
                    <option value="">Tất cả sản phẩm</option>
                    @foreach($products as $product)
                        <option value="{{ $product->sku }}" @selected(request('product_sku') === $product->sku)>{{ $product->sku }} - {{ $product->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-6">
                <label for="f-type" class="form-label">Thao tác</label>
                <select id="f-type" name="type" class="form-select">
                    <option value="">Tất cả thao tác</option>
                    @foreach($types as $value => $label)
                        <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-6 d-flex gap-2">
                <button class="btn btn-secondary flex-grow-1"><x-icon name="funnel" class="me-1" />Lọc</button>
                @if($hasFilter)
                    <a href="{{ route('admin.inventory.history') }}" class="btn btn-outline-secondary">Xoá lọc</a>
                @endif
            </div>
        </div>
    </div>
</form>

<div class="d-flex justify-content-between align-items-center mb-2 small text-muted">
    <span>
        @if($histories->total() > 0)
            Hiển thị {{ $histories->firstItem() }}–{{ $histories->lastItem() }} / {{ number_format($histories->total(), 0, ',', '.') }} bản ghi
        @else
            0 bản ghi
        @endif
    </span>
    <span>Mới nhất ở trên</span>
</div>

{{-- Bảng lịch sử --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Thời gian</th>
                    <th>Sản phẩm</th>
                    <th>Loại</th>
                    <th class="text-end">Trước</th>
                    <th class="text-end">Sau</th>
                    <th class="text-end">Thay đổi</th>
                    <th>Người thao tác</th>
                    <th>Ghi chú</th>
                </tr>
            </thead>
            <tbody>
            @forelse($histories as $history)
                @php
                    $q = $history->quantity;
                    $deltaClass = $q > 0 ? 'inv-delta--up' : ($q < 0 ? 'inv-delta--down' : 'inv-delta--zero');
                @endphp
                <tr>
                    <td class="text-nowrap">
                        {{ $history->created_at->format('d/m/Y') }}
                        <div class="small text-muted">{{ $history->created_at->format('H:i') }}</div>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $history->product_sku }}</div>
                        <div class="small text-muted">{{ $history->product?->name }}</div>
                    </td>
                    <td><span class="inv-type inv-type--{{ $history->type }}">{{ $types[$history->type] ?? $history->type }}</span></td>
                    <td class="inv-num text-muted">{{ number_format($history->old_stock, 0, ',', '.') }}</td>
                    <td class="inv-num">{{ number_format($history->new_stock, 0, ',', '.') }}</td>
                    <td class="inv-num inv-delta {{ $deltaClass }}">{{ $q > 0 ? '+' : '' }}{{ number_format($q, 0, ',', '.') }}</td>
                    <td>{{ $history->user?->full_name ?? 'Hệ thống' }}</td>
                    <td class="inv-note">
                        {{ $history->note ?: '—' }}
                        @if($history->supplier)<div class="small text-muted">NCC: {{ $history->supplier }}</div>@endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">
                    <div class="inv-empty">
                        <x-icon name="package-open" />
                        @if($hasFilter)
                            Không có bản ghi nào khớp bộ lọc.
                        @else
                            Chưa có lịch sử tồn kho. Hãy nhập kho hoặc điều chỉnh tồn kho để bắt đầu ghi nhận.
                        @endif
                    </div>
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $histories->links('pagination::bootstrap-5') }}</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
(function () {
    var fmt = new Intl.NumberFormat('vi-VN');
    var esc = function (t) { var d = document.createElement('div'); d.textContent = t == null ? '' : t; return d.innerHTML; };
    // Bỏ dấu để gõ "ban dai" vẫn ra "Bandai"
    var fold = function (t) {
        return (t || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd').replace(/Đ/g, 'D').toLowerCase();
    };

    // Biến <select> thường thành ô chọn có tìm kiếm. Nếu CDN lỗi thì <select> gốc vẫn dùng được.
    function enhance(select, withClear) {
        if (!window.TomSelect || !select) return null;
        var placeholder = 'Chọn sản phẩm', data = [], selected = select.value;
        Array.prototype.forEach.call(select.options, function (o) {
            if (o.value === '') { placeholder = o.textContent.trim(); return; }
            var parts = o.textContent.split(' - ');
            var sku = parts.shift().trim(), name = parts.join(' - ').trim();
            data.push({ value: o.value, text: o.textContent.trim(), sku: sku, name: name,
                        stock: o.dataset.stock === undefined ? null : parseInt(o.dataset.stock, 10),
                        search: fold(o.textContent) });
        });
        select.innerHTML = '';
        return new TomSelect(select, {
            options: data, items: selected ? [selected] : [],
            valueField: 'value', labelField: 'text', searchField: ['text', 'search'],
            placeholder: placeholder, maxOptions: 300, dropdownParent: 'body',
            plugins: withClear ? ['clear_button'] : [],
            render: {
                option: function (d) {
                    return '<div><span class="ts-sku">' + esc(d.sku) + '</span>' + esc(d.name) +
                        (d.stock === null ? '' : '<span class="ts-stock">Tồn ' + fmt.format(d.stock) + '</span>') + '</div>';
                },
                item: function (d) { return '<div><span class="ts-sku">' + esc(d.sku) + '</span>' + esc(d.name) + '</div>'; },
                no_results: function () { return '<div class="no-results">Không tìm thấy sản phẩm nào.</div>'; }
            }
        });
    }

    var filterTs = enhance(document.getElementById('f-sku'), true);

    document.querySelectorAll('.inv-form').forEach(function (form) {
        var sku = form.querySelector('.inv-sku');
        var qty = form.querySelector('.inv-qty');
        var hint = form.querySelector('[data-hint]');
        var mode = form.dataset.mode;
        var ts = enhance(sku, false);

        function stockOf() {
            if (!sku.value) return null;
            if (ts && ts.options[sku.value]) return ts.options[sku.value].stock;
            return null;
        }
        function render() {
            var cur = stockOf();
            if (!sku.value || cur === null) { hint.textContent = 'Chọn sản phẩm để xem tồn kho hiện tại.'; return; }
            var v = qty.value === '' ? null : parseInt(qty.value, 10);
            var html = 'Tồn hiện tại: <b>' + fmt.format(cur) + '</b>';
            if (v !== null && !isNaN(v)) {
                var after = mode === 'import' ? cur + v : v;
                var diff = after - cur;
                html += ' &rarr; sau khi lưu: <b>' + fmt.format(after) + '</b>';
                if (mode === 'adjust') {
                    html += ' (<b class="' + (diff > 0 ? 'text-success' : diff < 0 ? 'text-danger' : '') + '">' + (diff > 0 ? '+' : '') + fmt.format(diff) + '</b>)';
                }
            }
            hint.innerHTML = html;
        }
        if (ts) ts.on('change', render);
        sku.addEventListener('change', render);
        qty.addEventListener('input', render);
        render();
    });
})();
</script>
@endsection
