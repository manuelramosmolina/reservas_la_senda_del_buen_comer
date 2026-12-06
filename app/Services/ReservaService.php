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
    public function __construct(
        private DisponibilidadService $disponibilidad,
        private NotificadorReservas $notificador,
    ) {
    }

    /**
     * Crea una reserva en estado "pendiente" y le asigna mesa(s).
     * Se hace dentro de una transacción bloqueando las mesas, para que dos
     * peticiones simultáneas no puedan quedarse con la misma mesa.
     *
     * @param array{fecha:string,turno:string,hora:string,comensales:int,zona:string,notas?:?string} $datos
     */
    public function crear(User $usuario, array $datos): Reserva
    {
        $fecha = Carbon::parse($datos['fecha'])->startOfDay();
        $comensales = (int) $datos['comensales'];

        if (! in_array($datos['zona'], config('restaurante.zonas'), true)) {
            throw ValidationException::withMessages(['zona' => __('Zona no válida.')]);
        }

        if ($error = $this->disponibilidad->validarSolicitud($fecha, $datos['turno'], $datos['hora'], $comensales)) {
            [$campo, $mensaje] = $error;
            throw ValidationException::withMessages([$campo => $mensaje]);
        }

        $reserva = DB::transaction(function () use ($usuario, $datos, $fecha, $comensales) {
            // Serializa las reservas concurrentes (en MySQL/InnoDB bloquea las filas)
            Mesa::where('activa', true)->lockForUpdate()->get();

            $mesas = $this->disponibilidad->asignarMesas($fecha, $datos['turno'], $comensales, $datos['zona']);

            if ($mesas === null) {
                $alternativas = $this->disponibilidad->alternativas($fecha, $datos['turno'], $comensales, $datos['zona']);
                $mensaje = __('No quedan mesas en :zona para la :turno de ese día.', ['zona' => __($datos['zona']), 'turno' => __($datos['turno'])]);
                $mensaje .= ' '.($alternativas
                    ? __('Sí hay sitio en: :opciones.', ['opciones' => implode(', ', $alternativas)])
                    : __('Ese día está completo; prueba otra fecha.'));

                throw ValidationException::withMessages(['comensales' => $mensaje]);
            }

            $reserva = Reserva::create([
                'user_id' => $usuario->id,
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

        // Fuera de la transacción: el email no debe bloquear las mesas ni deshacer la reserva
        $this->notificador->recibida($reserva);

        return $reserva;
    }

    /** Cambia el estado respetando las transiciones permitidas. */
    public function cambiarEstado(Reserva $reserva, EstadoReserva $nuevo): Reserva
    {
        if (! $reserva->estado->puedePasarA($nuevo)) {
            throw ValidationException::withMessages([
                'estado' => "No se puede pasar de «{$reserva->estado->etiqueta()}» a «{$nuevo->etiqueta()}».",
            ]);
        }

        // Lo pasado no se reescribe: si ya pasó la hora (aunque sea hoy), solo se apunta quién no vino.
        // Así no se confirma, rechaza ni cancela una comida que ya pasó (y no le llega al cliente un email sin sentido).
        if ($reserva->yaPaso() && $nuevo !== EstadoReserva::NoPresentado) {
            throw ValidationException::withMessages([
                'estado' => 'Ya pasó la hora de esta reserva: solo se puede marcar como «no presentado».',
            ]);
        }

        if ($nuevo === EstadoReserva::NoPresentado && ! $reserva->puedeMarcarseNoPresentado()) {
            throw ValidationException::withMessages([
                'estado' => 'Todavía no ha llegado la hora de la reserva.',
            ]);
        }

        $reserva->update(['estado' => $nuevo]);

        $this->notificador->cambioDeEstado($reserva);

        return $reserva;
    }
}
