<?php

namespace App\Services;

use App\Enums\EstadoReserva;
use App\Mail\ReservaConfirmada;
use App\Mail\ReservaRecibida;
use App\Mail\ReservaRechazada;
use App\Models\Reserva;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Envía al cliente los emails de su reserva.
 * Si el correo falla (servidor SMTP caído, credenciales mal puestas...), la reserva
 * sigue adelante: el error se apunta en el log y el cliente lo ve igualmente en «Mis reservas».
 */
class NotificadorReservas
{
    public function recibida(Reserva $reserva): void
    {
        $this->enviar($reserva, new ReservaRecibida($reserva));
    }

    /** Solo se avisa de los cambios que decide el restaurante y el cliente necesita saber. */
    public function cambioDeEstado(Reserva $reserva): void
    {
        $email = match ($reserva->estado) {
            EstadoReserva::Confirmada => new ReservaConfirmada($reserva),
            EstadoReserva::Rechazada => new ReservaRechazada($reserva),
            default => null,
        };

        if ($email) {
            $this->enviar($reserva, $email);
        }
    }

    private function enviar(Reserva $reserva, Mailable $email): void
    {
        try {
            Mail::to($reserva->user)->send($email);
        } catch (Throwable $excepcion) {
            Log::warning("No se pudo enviar el email de la reserva {$reserva->id}: {$excepcion->getMessage()}");
        }
    }
}
