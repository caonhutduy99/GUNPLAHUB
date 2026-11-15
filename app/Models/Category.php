<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    public const KIND_GUNPLA = 'gunpla';

    public const KIND_TOOLS = 'tools';

    public const KIND_FIGURES = 'figures';

    /** Nhóm danh mục (khóa => nhãn hiển thị) */
    public const KINDS = [
        self::KIND_GUNPLA => 'Gundam / Mecha',
        self::KIND_TOOLS => 'Dụng cụ',
        self::KIND_FIGURES => 'Mô hình nhân vật',
    ];

    protected $fillable = ['name', 'kind', 'sort_order'];

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /** Tên rút gọn để hiển thị ở bộ lọc: "Gunpla HG" -> "HG" */
    public function getShortNameAttribute(): string
    {
        return preg_replace('/^Gunpla\s+/', '', $this->name);
    }

    public function isGunpla(): bool
    {
        return $this->kind === self::KIND_GUNPLA;
    }

    public function getKindLabelAttribute(): string
    {
        return self::KINDS[$this->kind] ?? $this->kind;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
