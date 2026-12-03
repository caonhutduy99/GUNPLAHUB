<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryHistory extends Model
{
    public const INITIAL = 'initial';
    public const IMPORT = 'import';
    public const EXPORT = 'export';
    public const ADJUST = 'adjust';

    protected $fillable = [
        'product_sku', 'user_id', 'type', 'old_stock', 'new_stock', 'quantity',
        'supplier', 'note', 'reference_id',
    ];

    protected function casts(): array
    {
        return ['old_stock' => 'integer', 'new_stock' => 'integer', 'quantity' => 'integer'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_sku', 'sku');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
