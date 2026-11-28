<?php

namespace App\Enums;

enum EstadoReserva: string
{
    case Pendiente = 'pendiente';
    case Confirmada = 'confirmada';
    case Rechazada = 'rechazada';
    case Cancelada = 'cancelada';

    /** Estados en los que la reserva ocupa mesa. */
    public function ocupaMesa(): bool
    {
        return in_array($this, [self::Pendiente, self::Confirmada], true);
    }

    /** Transiciones permitidas. */
    public function puedePasarA(self $nuevo): bool
    {
        return match ($this) {
            self::Pendiente => in_array($nuevo, [self::Confirmada, self::Rechazada, self::Cancelada], true),
            self::Confirmada => $nuevo === self::Cancelada,
            default => false, // rechazada y cancelada son estados finales
        };
    }

    /** Valores que ocupan mesa, para usar en consultas. */
    public static function ocupantes(): array
    {
        return [self::Pendiente->value, self::Confirmada->value];
    }
}
