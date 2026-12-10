<?php

namespace App\Enums;

enum TipoRetirante: string
{
    case Guarda = 'GUARDA';
    case Servidor = 'SERVIDOR';
    case Terceirizado = 'TERCEIRIZADO';

    public function label(): string
    {
        return match ($this) {
            self::Guarda => 'Guarda',
            self::Servidor => 'Servidor',
            self::Terceirizado => 'Terceirizado',
        };
    }
}
