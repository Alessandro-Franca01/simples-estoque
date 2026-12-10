<?php

namespace App\Models;

use App\Enums\StatusInventario;
use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventory extends Model
{
    use Auditavel;

    public const NOME_AUDITORIA = 'Inventário';

    protected $guarded = [];

    protected $attributes = ['status' => 'aberto'];

    protected function casts(): array
    {
        return ['status' => StatusInventario::class, 'closed_at' => 'datetime'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }

    public function openedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'opened_by');
    }

    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function aberto(): bool
    {
        return $this->status === StatusInventario::Aberto;
    }
}
