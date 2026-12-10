<?php

namespace App\Enums;

enum StatusInventario: string
{
    case Aberto = 'aberto';
    case Finalizado = 'finalizado';
    case Cancelado = 'cancelado';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function cor(): string
    {
        return match ($this) {
            self::Aberto => 'bg-amber-100 text-amber-800',
            self::Finalizado => 'bg-emerald-100 text-emerald-800',
            self::Cancelado => 'bg-slate-200 text-slate-700',
        };
    }
}
