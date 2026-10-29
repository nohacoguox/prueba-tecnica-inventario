<?php

namespace App\Enums;

enum TipoMovimiento: string
{
    case Entrada = 'entrada';
    case Salida = 'salida';
    case Reversion = 'reversion';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Entrada => 'Entrada',
            self::Salida => 'Salida',
            self::Reversion => 'Reversión',
        };
    }

    public function factor(): int
    {
        return match ($this) {
            self::Entrada => 1,
            self::Salida => -1,
            self::Reversion => throw new \LogicException('La reversión usa el factor inverso del original'),
        };
    }
    
}
