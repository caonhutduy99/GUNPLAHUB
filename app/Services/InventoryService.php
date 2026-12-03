<?php

namespace App\Services;

use App\Models\InventoryHistory;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function import(string $sku, int $quantity, ?string $supplier, ?string $note, ?int $userId): InventoryHistory
    {
        if ($quantity < 1) {
            throw ValidationException::withMessages(['quantity' => 'Số lượng nhập phải lớn hơn 0.']);
        }

        return DB::transaction(function () use ($sku, $quantity, $supplier, $note, $userId) {
            $product = Product::whereKey($sku)->lockForUpdate()->firstOrFail();
            $oldStock = (int) $product->stock_quantity;
            $newStock = $oldStock + $quantity;
            $product->update(['stock_quantity' => $newStock, 'status' => $product->status === 'Ngừng kinh doanh' ? $product->status : 'Còn hàng']);

            return InventoryHistory::create([
                'product_sku' => $product->sku, 'user_id' => $userId,
                'type' => InventoryHistory::IMPORT, 'old_stock' => $oldStock,
                'new_stock' => $newStock, 'quantity' => $quantity,
                'supplier' => $supplier, 'note' => $note,
            ]);
        });
    }

    public function adjust(string $sku, int $newStock, ?string $note, ?int $userId): InventoryHistory
    {
        if ($newStock < 0) {
            throw ValidationException::withMessages(['new_stock' => 'Tồn kho không được âm.']);
        }

        return DB::transaction(function () use ($sku, $newStock, $note, $userId) {
            $product = Product::whereKey($sku)->lockForUpdate()->firstOrFail();
            $oldStock = (int) $product->stock_quantity;
            $product->update(['stock_quantity' => $newStock, 'status' => $product->status === 'Ngừng kinh doanh' ? $product->status : ($newStock > 0 ? 'Còn hàng' : 'Hết hàng')]);

            return InventoryHistory::create([
                'product_sku' => $product->sku, 'user_id' => $userId,
                'type' => InventoryHistory::ADJUST, 'old_stock' => $oldStock,
                'new_stock' => $newStock, 'quantity' => $newStock - $oldStock,
                'note' => $note,
            ]);
        });
    }
}
