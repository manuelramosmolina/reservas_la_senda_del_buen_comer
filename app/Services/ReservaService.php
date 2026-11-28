<?php

namespace App\Services;

use App\Enums\EstadoReserva;
use App\Models\Mesa;
use App\Models\Reserva;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservaService
{
    public function __construct(private DisponibilidadService $disponibilidad)
    {
    }

    /**
     * Crea una reserva en estado "pendiente" y le asigna mesa(s).
     * Se hace dentro de una transacción bloqueando las mesas, para que dos
     * peticiones simultáneas no puedan quedarse con la misma mesa.
     *
     * @param array{fecha:string,turno:string,hora:string,comensales:int,zona:string,notas?:?string} $datos
     */
    public function crear(User $user, array $datos): Reserva
    {
        $fecha = Carbon::parse($datos['fecha'])->startOfDay();
        $comensales = (int) $datos['comensales'];

        if (! in_array($datos['zona'], config('restaurante.zonas'), true)) {
            throw ValidationException::withMessages(['zona' => 'Zona no válida.']);
        }

        if ($error = $this->disponibilidad->validarSolicitud($fecha, $datos['turno'], $datos['hora'], $comensales)) {
            [$campo, $mensaje] = $error;
            throw ValidationException::withMessages([$campo => $mensaje]);
        }

        return DB::transaction(function () use ($user, $datos, $fecha, $comensales) {
            // Serializa las reservas concurrentes (en MySQL/InnoDB bloquea las filas)
            Mesa::where('activa', true)->lockForUpdate()->get();

            $mesas = $this->disponibilidad->asignarMesas($fecha, $datos['turno'], $comensales, $datos['zona']);

            if ($mesas === null) {
                throw ValidationException::withMessages([
                    'comensales' => 'No quedan mesas disponibles para ese turno y zona. Prueba otra zona, turno o fecha.',
                ]);
            }

            $reserva = Reserva::create([
                'user_id' => $user->id,
                'fecha' => $fecha,
                'turno' => $datos['turno'],
                'hora' => $datos['hora'],
                'comensales' => $comensales,
                'zona' => $datos['zona'],
                'estado' => EstadoReserva::Pendiente,
                'notas' => $datos['notas'] ?? null,
            ]);

            $reserva->mesas()->attach($mesas->pluck('id'));

            return $reserva->load('mesas');
        });
    }

    /** Cambia el estado respetando las transiciones permitidas. */
    public function cambiarEstado(Reserva $reserva, EstadoReserva $nuevo): Reserva
    {
        if (! $reserva->estado->puedePasarA($nuevo)) {
            throw ValidationException::withMessages([
                'estado' => "No se puede pasar de {$reserva->estado->value} a {$nuevo->value}.",
            ]);
        }

        $reserva->update(['estado' => $nuevo]);

        return $reserva;
    }
}
