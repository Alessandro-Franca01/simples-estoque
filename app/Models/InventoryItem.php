<?php

namespace App\Models;

use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryItem extends Model
{
    use Auditavel;

    public const NOME_AUDITORIA = 'Contagem';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['system_stock' => 'integer', 'counted_quantity' => 'integer'];
    }

    public function descricaoAuditoria(): string
    {
        return "Contagem: {$this->product->name} (inventário #{$this->inventory_id})";
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function diferenca(): ?int
    {
        return $this->counted_quantity === null ? null : $this->counted_quantity - $this->system_stock;
    }
}
