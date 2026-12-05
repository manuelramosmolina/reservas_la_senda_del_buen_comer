<?php

namespace App\Enums;

enum EstadoReserva: string
{
    case Pendiente = 'pendiente';
    case Confirmada = 'confirmada';
    case Rechazada = 'rechazada';
    case Cancelada = 'cancelada';
    case NoPresentado = 'ausente'; // confirmada, pero el cliente no vino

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
            self::Confirmada => in_array($nuevo, [self::Cancelada, self::NoPresentado], true),
            default => false, // rechazada, cancelada y no presentado son estados finales
        };
    }

    /** Texto para mostrar al usuario (en el idioma activo). */
    public function etiqueta(): string
    {
        return match ($this) {
            self::Pendiente => __('Pendiente'),
            self::Confirmada => __('Confirmada'),
            self::Rechazada => __('Rechazada'),
            self::Cancelada => __('Cancelada'),
            self::NoPresentado => __('No presentado'),
        };
    }

    /** Color de la etiqueta (clases de Bootstrap). */
    public function color(): string
    {
        return match ($this) {
            self::Pendiente => 'warning',
            self::Confirmada => 'success',
            self::Rechazada => 'danger',
            self::Cancelada => 'secondary',
            self::NoPresentado => 'dark',
        };
    }

    /** Valores que ocupan mesa, para usar en consultas. */
    public static function ocupantes(): array
    {
        return [self::Pendiente->value, self::Confirmada->value];
    }
}
