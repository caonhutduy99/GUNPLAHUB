@extends('layouts.app')

@section('title', 'Lịch sử tồn kho - GunplaHub')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h3 class="mb-0">Lịch sử tồn kho</h3>
    <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.reports.inventory') }}">Xem báo cáo tồn kho</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-body">
            <h5>Nhập kho</h5>
            <form method="POST" action="{{ route('admin.inventory.import') }}" class="row g-2">
                @csrf
                <div class="col-12"><select name="product_sku" class="form-select" required><option value="">Chọn sản phẩm</option>@foreach($products as $product)<option value="{{ $product->sku }}">{{ $product->sku }} - {{ $product->name }}</option>@endforeach</select></div>
                <div class="col-md-4"><input type="number" name="quantity" min="1" class="form-control" placeholder="Số lượng" required></div>
                <div class="col-md-8"><input name="supplier" class="form-control" placeholder="Nhà cung cấp (không bắt buộc)"></div>
                <div class="col-12"><input name="note" class="form-control" placeholder="Ghi chú"></div>
                <div class="col-12"><button class="btn btn-primary">Nhập kho</button></div>
            </form>
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-body">
            <h5>Điều chỉnh / kiểm kê</h5>
            <form method="POST" action="{{ route('admin.inventory.adjust') }}" class="row g-2">
                @csrf
                <div class="col-12"><select name="product_sku" class="form-select" required><option value="">Chọn sản phẩm</option>@foreach($products as $product)<option value="{{ $product->sku }}">{{ $product->sku }} - {{ $product->name }}</option>@endforeach</select></div>
                <div class="col-md-4"><input type="number" name="new_stock" min="0" class="form-control" placeholder="Tồn kho mới" required></div>
                <div class="col-md-8"><input name="note" class="form-control" placeholder="Lý do điều chỉnh" required></div>
                <div class="col-12"><button class="btn btn-warning">Lưu điều chỉnh</button></div>
            </form>
        </div></div>
    </div>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
        <select name="product_sku" class="form-select">
            <option value="">Tất cả sản phẩm</option>
            @foreach($products as $product)
                <option value="{{ $product->sku }}" @selected(request('product_sku') === $product->sku)>{{ $product->sku }} - {{ $product->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="type" class="form-select">
            <option value="">Tất cả thao tác</option>
            @foreach($types as $value => $label)
                <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Lọc</button></div>
</form>

<div class="table-responsive card"><table class="table align-middle mb-0">
    <thead><tr><th>Thời gian</th><th>Sản phẩm</th><th>Loại</th><th>Trước</th><th>Sau</th><th>Thay đổi</th><th>Người thao tác</th><th>Ghi chú</th></tr></thead>
    <tbody>
    @forelse($histories as $history)
        <tr>
            <td>{{ $history->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $history->product_sku }}<br><small class="text-muted">{{ $history->product?->name }}</small></td>
            <td>{{ $types[$history->type] ?? $history->type }}</td>
            <td>{{ $history->old_stock }}</td><td>{{ $history->new_stock }}</td>
            <td class="{{ $history->quantity < 0 ? 'text-danger' : 'text-success' }}">{{ $history->quantity > 0 ? '+' : '' }}{{ $history->quantity }}</td>
            <td>{{ $history->user?->full_name ?? 'Hệ thống' }}</td><td>{{ $history->note }}</td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center py-4">Chưa có lịch sử tồn kho.</td></tr>
    @endforelse
    </tbody>
</table></div>
<div class="mt-3">{{ $histories->links('pagination::bootstrap-5') }}</div>
@endsection
