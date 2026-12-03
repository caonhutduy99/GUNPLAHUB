<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryHistory;
use App\Models\Product;
use App\Services\InventoryService;
use App\Support\ValidationMessages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function import(Request $request, InventoryService $inventory): RedirectResponse
    {
        $data = $request->validate([
            'product_sku' => ['required', 'string', 'exists:products,sku'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:255'],
        ], ValidationMessages::common(), [
            'product_sku' => 'Mã SKU', 'quantity' => 'Số lượng nhập',
            'supplier' => 'Nhà cung cấp', 'note' => 'Ghi chú',
        ]);

        $inventory->import($data['product_sku'], (int) $data['quantity'], $data['supplier'] ?? null, $data['note'] ?? null, auth()->id());

        return back()->with('success', 'Đã nhập kho và lưu lịch sử tồn kho.');
    }

    public function adjust(Request $request, InventoryService $inventory): RedirectResponse
    {
        $data = $request->validate([
            'product_sku' => ['required', 'string', 'exists:products,sku'],
            'new_stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'note' => ['required', 'string', 'max:255'],
        ], ValidationMessages::common(), [
            'product_sku' => 'Mã SKU', 'new_stock' => 'Tồn kho mới', 'note' => 'Lý do điều chỉnh',
        ]);

        $inventory->adjust($data['product_sku'], (int) $data['new_stock'], $data['note'], auth()->id());

        return back()->with('success', 'Đã điều chỉnh tồn kho và lưu lịch sử.');
    }

    public function history(Request $request)
    {
        $query = InventoryHistory::with(['user', 'product'])->latest();

        if ($request->filled('product_sku')) {
            $query->where('product_sku', $request->input('product_sku'));
        }
        if ($request->filled('type') && in_array($request->input('type'), [
            InventoryHistory::INITIAL, InventoryHistory::IMPORT, InventoryHistory::EXPORT, InventoryHistory::ADJUST,
        ], true)) {
            $query->where('type', $request->input('type'));
        }

        return view('admin.inventory.history', [
            'histories' => $query->paginate(25)->withQueryString(),
            'products' => Product::orderBy('sku')->get(['sku', 'name', 'stock_quantity']),
            'types' => [
                InventoryHistory::INITIAL => 'Tồn kho ban đầu',
                InventoryHistory::IMPORT => 'Nhập kho',
                InventoryHistory::EXPORT => 'Xuất kho',
                InventoryHistory::ADJUST => 'Điều chỉnh',
            ],
        ]);
    }
}
