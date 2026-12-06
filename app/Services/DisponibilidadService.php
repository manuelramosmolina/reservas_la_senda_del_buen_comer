<?php

namespace App\Services;

use App\Enums\EstadoReserva;
use App\Models\DiaBloqueado;
use App\Models\Mesa;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Reglas de disponibilidad: qué días y turnos se pueden reservar
 * y qué mesas quedan libres. No escribe nada en la base de datos.
 *
 * Modelo simplificado: una reserva ocupa sus mesas durante TODO el turno.
 */
class DisponibilidadService
{
    /** Motivo por el que el restaurante no abre ese día, o null si abre. */
    public function motivoCierre(CarbonInterface $fecha): ?string
    {
        if (in_array($fecha->dayOfWeekIso, config('restaurante.dias_cerrados'), true)) {
            return __('El restaurante cierra ese día de la semana.');
        }

        $bloqueo = DiaBloqueado::whereDate('fecha', $fecha->toDateString())->first();
        if ($bloqueo) {
            return $bloqueo->motivo
                ? __('El restaurante permanece cerrado ese día (:motivo).', ['motivo' => $bloqueo->motivo])
                : __('El restaurante permanece cerrado ese día.');
        }

        return null;
    }

    /** Turnos disponibles ese día: ['comida' => ['13:00','16:00'], ...]. Vacío si cierra. */
    public function turnosDeFecha(CarbonInterface $fecha): array
    {
        if ($this->motivoCierre($fecha) !== null) {
            return [];
        }

        return config('restaurante.horarios.'.$fecha->dayOfWeekIso, []);
    }

    /**
     * Primera hora que se puede reservar hoy: ahora + el margen mínimo.
     * Si ese margen pasa de medianoche, hoy ya no se puede reservar nada ('24:00').
     */
    public function horaMinimaHoy(): string
    {
        $minima = now()->addMinutes(config('restaurante.minutos_minimos_antelacion', 0));

        return $minima->isSameDay(today()) ? $minima->format('H:i') : '24:00';
    }

    /**
     * El día está abierto y le queda al menos una hora reservable.
     * Para hoy, alguno de sus turnos tiene que terminar después de la hora mínima.
     */
    public function quedanHoras(CarbonInterface $fecha): bool
    {
        $turnos = $this->turnosDeFecha($fecha); // vacío si cierra (lunes o día bloqueado)
        if ($turnos === []) {
            return false;
        }
        if (! $fecha->isToday()) {
            return true;
        }

        $minima = $this->horaMinimaHoy();

        return collect($turnos)->contains(fn (array $franja) => $franja[1] >= $minima);
    }

    /**
     * Valida las reglas de la solicitud (no mira mesas).
     * Devuelve [campo, mensaje] si hay error, o null si es válida.
     */
    public function validarSolicitud(CarbonInterface $fecha, string $turno, string $hora, int $comensales): ?array
    {
        $hoy = Carbon::today();

        if ($fecha->copy()->startOfDay()->lt($hoy)) {
            return ['fecha', __('No se puede reservar en una fecha pasada.')];
        }

        $limite = config('restaurante.dias_antelacion');
        if ($fecha->copy()->startOfDay()->gt($hoy->copy()->addDays($limite))) {
            return ['fecha', __('Solo se puede reservar con un máximo de :dias días de antelación.', ['dias' => $limite])];
        }

        $max = config('restaurante.max_comensales');
        if ($comensales < 1 || $comensales > $max) {
            return ['comensales', __('El número de comensales debe estar entre 1 y :max.', ['max' => $max])];
        }

        if ($motivo = $this->motivoCierre($fecha)) {
            return ['fecha', $motivo];
        }

        $turnos = $this->turnosDeFecha($fecha);
        if (! isset($turnos[$turno])) {
            return ['turno', __('Ese turno no está disponible para la fecha elegida.')];
        }

        [$inicio, $fin] = $turnos[$turno];
        if ($hora < $inicio || $hora > $fin) {
            return ['hora', __('La hora debe estar entre las :inicio y las :fin.', ['inicio' => $inicio, 'fin' => $fin])];
        }

        // Para hoy, la hora tiene que quedar a un mínimo de minutos vista
        $minimo = config('restaurante.minutos_minimos_antelacion', 0);
        if (Carbon::parse($fecha->toDateString().' '.$hora)->lt(now()->addMinutes($minimo))) {
            return ['hora', __('Esa hora ya ha pasado o está demasiado cerca. Reserva con al menos :minutos minutos de antelación.', ['minutos' => $minimo])];
        }

        return null;
    }

    /**
     * Si no hay hueco, busca otras opciones el mismo día:
     * otra zona en el mismo turno y cualquier zona en el otro turno.
     * Devuelve textos como "interior (comida)".
     */
    public function alternativas(CarbonInterface $fecha, string $turno, int $comensales, string $zona): array
    {
        $opciones = [];

        foreach (array_keys($this->turnosDeFecha($fecha)) as $otroTurno) {
            foreach (config('restaurante.zonas') as $otraZona) {
                if ($otroTurno === $turno && $otraZona === $zona) {
                    continue; // es la opción que ya está llena
                }
                if ($this->hayDisponibilidad($fecha, $otroTurno, $comensales, $otraZona)) {
                    $opciones[] = __($otraZona).' ('.__($otroTurno).')';
                }
            }
        }

        return $opciones;
    }

    /** IDs de mesas ocupadas por reservas pendientes o confirmadas en ese turno. */
    public function idsMesasOcupadas(CarbonInterface $fecha, string $turno): Collection
    {
        return DB::table('mesa_reserva')
            ->join('reservas', 'reservas.id', '=', 'mesa_reserva.reserva_id')
            ->whereDate('reservas.fecha', $fecha->toDateString())
            ->where('reservas.turno', $turno)
            ->whereIn('reservas.estado', EstadoReserva::ocupantes())
            ->pluck('mesa_reserva.mesa_id');
    }

    /** Mesas activas y libres de una zona, de menor a mayor capacidad. */
    public function mesasLibres(CarbonInterface $fecha, string $turno, string $zona): Collection
    {
        return Mesa::where('activa', true)
            ->where('zona', $zona)
            ->whereNotIn('id', $this->idsMesasOcupadas($fecha, $turno))
            ->orderBy('capacidad')
            ->orderBy('id')
            ->get();
    }

    /**
     * Elige mesas para el grupo:
     *  1) la mesa libre más pequeña donde quepan;
     *  2) si no hay ninguna, une mesas de la misma zona (las mayores primero).
     * Devuelve null si no hay hueco.
     */
    public function asignarMesas(CarbonInterface $fecha, string $turno, int $comensales, string $zona): ?Collection
    {
        $libres = $this->mesasLibres($fecha, $turno, $zona);

        $unica = $libres->first(fn (Mesa $m) => $m->capacidad >= $comensales);
        if ($unica) {
            return collect([$unica]);
        }

        $seleccion = collect();
        $capacidad = 0;
        foreach ($libres->sortByDesc('capacidad') as $mesa) {
            $seleccion->push($mesa);
            $capacidad += $mesa->capacidad;
            if ($capacidad >= $comensales) {
                return $seleccion;
            }
        }

        return null;
    }

    public function hayDisponibilidad(CarbonInterface $fecha, string $turno, int $comensales, string $zona): bool
    {
        return $this->asignarMesas($fecha, $turno, $comensales, $zona) !== null;
    }
}
