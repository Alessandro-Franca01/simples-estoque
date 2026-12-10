<?php

namespace App\Models;

use App\Enums\TipoRetirante;
use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipient extends Model
{
    use Auditavel;

    public const NOME_AUDITORIA = 'Pessoa que retira';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['type' => TipoRetirante::class];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
