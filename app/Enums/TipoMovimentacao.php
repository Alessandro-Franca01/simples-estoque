<?php

namespace App\Enums;

enum TipoMovimentacao: string
{
    case Entrada = 'entrada';
    case Saida = 'saida';
    case Ajuste = 'ajuste';

    public function label(): string
    {
        return match ($this) {
            self::Entrada => 'Entrada',
            self::Saida => 'Saída',
            self::Ajuste => 'Ajuste',
        };
    }

    public function cor(): string
    {
        return match ($this) {
            self::Entrada => 'bg-emerald-100 text-emerald-800',
            self::Saida => 'bg-rose-100 text-rose-800',
            self::Ajuste => 'bg-amber-100 text-amber-800',
        };
    }
}
