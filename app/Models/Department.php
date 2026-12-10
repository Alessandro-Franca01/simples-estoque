<?php

namespace App\Models;

use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use Auditavel;

    public const NOME_AUDITORIA = 'Setor';

    protected $guarded = [];

    public function recipients(): HasMany
    {
        return $this->hasMany(Recipient::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
