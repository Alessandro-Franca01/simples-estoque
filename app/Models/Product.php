<?php

namespace App\Models;

use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use Auditavel;

    public const NOME_AUDITORIA = 'Produto';

    protected $guarded = [];

    protected $attributes = ['stock' => 0, 'active' => true];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'min_stock' => 'integer',
            'stock' => 'integer',
            'active' => 'boolean',
        ];
    }

    /** O saldo é auditado pelas movimentações. */
    protected function ignorarNaAuditoria(): array
    {
        return ['stock'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }

    public function estoqueBaixo(): bool
    {
        return $this->stock < $this->min_stock;
    }

    public function scopeAtivos(Builder $query): void
    {
        $query->where('active', true);
    }

    public function scopeComEstoqueBaixo(Builder $query): void
    {
        $query->whereColumn('stock', '<', 'min_stock');
    }

    public function scopeFiltrar(Builder $query, array $filtros): void
    {
        $query
            ->when($filtros['busca'] ?? null, fn (Builder $q, $busca) => $q->where(
                fn (Builder $w) => $w->where('name', 'like', "%{$busca}%")->orWhere('code', 'like', "%{$busca}%")
            ))
            ->when($filtros['categoria'] ?? null, fn (Builder $q, $id) => $q->where('category_id', $id))
            ->when($filtros['fornecedor'] ?? null, fn (Builder $q, $id) => $q->where('supplier_id', $id))
            ->when($filtros['baixo'] ?? null, fn (Builder $q) => $q->comEstoqueBaixo());
    }
}
