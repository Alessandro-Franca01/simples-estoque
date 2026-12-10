<?php

namespace App\Models;

use App\Enums\TipoMovimentacao;
use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class StockMovement extends Model
{
    use Auditavel;

    public const NOME_AUDITORIA = 'Movimentação';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'type' => TipoMovimentacao::class,
            'quantity' => 'integer',
            'stock_before' => 'integer',
            'stock_after' => 'integer',
        ];
    }

    public function descricaoAuditoria(): string
    {
        return "Movimentação: {$this->type->label()} de {$this->product->name}";
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(Recipient::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Quantidade com sinal, para exibição (+10, -3). */
    public function variacao(): string
    {
        $delta = $this->stock_after - $this->stock_before;

        return ($delta > 0 ? '+' : '').$delta;
    }

    public function scopeFiltrar(Builder $query, array $filtros): void
    {
        $query
            ->when($filtros['de'] ?? null, fn (Builder $q, $de) => $q->where('created_at', '>=', Carbon::parse($de)->startOfDay()))
            ->when($filtros['ate'] ?? null, fn (Builder $q, $ate) => $q->where('created_at', '<=', Carbon::parse($ate)->endOfDay()))
            ->when($filtros['tipo'] ?? null, fn (Builder $q, $tipo) => $q->where('type', $tipo))
            ->when($filtros['produto'] ?? null, fn (Builder $q, $id) => $q->where('product_id', $id))
            ->when($filtros['setor'] ?? null, fn (Builder $q, $id) => $q->where('department_id', $id))
            ->when($filtros['retirante'] ?? null, fn (Builder $q, $id) => $q->where('recipient_id', $id));
    }
}
