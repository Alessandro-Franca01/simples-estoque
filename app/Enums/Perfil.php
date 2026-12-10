<?php

namespace App\Enums;

enum Perfil: string
{
    case Admin = 'admin';
    case Operador = 'operador';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Operador => 'Operador',
        };
    }
}
