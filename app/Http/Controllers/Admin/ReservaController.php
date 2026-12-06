<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoReserva;
use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Reserva;
use App\Services\DisponibilidadService;
use App\Services\ReservaService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ReservaController extends Controller
{
    /** Días que se muestran en la tira de navegación. */
    private const DIAS_TIRA = 14;

    public function __construct(
        private ReservaService $reservas,
        private DisponibilidadService $disponibilidad,
    ) {
    }

    /** Agenda del día: tira de días, ocupación, filtros y reservas agrupadas por hora. */
    public function index(Request $request): View
    {
        $fecha = $this->fechaDesdePeticion($request->query('fecha'));
        $turno = in_array($request->query('turno'), ['comida', 'cena'], true) ? $request->query('turno') : null;
        $estado = EstadoReserva::tryFrom((string) $request->query('estado'));

        // Todas las reservas del día (para los contadores) y las filtradas (para la lista)
        $delDia = Reserva::with(['user', 'mesas'])
            ->whereDate('fecha', $fecha->toDateString())
            ->orderBy('hora')
            ->get();

        $filtradas = $delDia
            ->when($turno, fn ($c) => $c->where('turno', $turno))
            ->when($estado, fn ($c) => $c->filter(fn (Reserva $r) => $r->estado === $estado));

        // Agenda agrupada por turno y, dentro, por hora
        $agenda = $filtradas
            ->sortBy(fn (Reserva $r) => ($r->turno === 'comida' ? '0' : '1').$r->hora)
            ->groupBy('turno')
            ->map(fn ($reservas) => $reservas->groupBy('hora'));

        return view('admin.agenda', [
            'fecha' => $fecha,
            'motivoCierre' => $this->disponibilidad->motivoCierre($fecha),
            'agenda' => $agenda,
            'totalFiltradas' => $filtradas->count(),
            'contadorTurno' => $delDia->countBy('turno'),
            'contadorEstado' => $delDia->countBy(fn (Reserva $r) => $r->estado->value),
            'totalDia' => $delDia->count(),
            'ocupacion' => $this->ocupacion($fecha, $delDia),
            'tira' => $this->tiraDeDias($fecha),
            // Pendientes que aún se pueden atender: las de hoy cuya hora ya pasó quedan sin confirmar
            'pendientes' => Reserva::with('user')
                ->where('estado', EstadoReserva::Pendiente->value)
                ->whereDate('fecha', '>=', today()->toDateString())
                ->orderBy('fecha')
                ->orderBy('hora')
                ->get()
                ->reject(fn (Reserva $r) => $r->yaPaso())
                ->values(),
            'filtroTurno' => $turno,
            'filtroEstado' => $estado,
        ]);
    }

    /** Ficha de una reserva con todos sus datos y acciones. */
    public function show(Reserva $reserva): View
    {
        $reserva->load(['user', 'mesas']);

        // Historial del cliente: ayuda a reconocer clientes habituales
        $otras = Reserva::where('user_id', $reserva->user_id)
            ->where('id', '!=', $reserva->id)
            ->orderByDesc('fecha')
            ->get();

        return view('admin.reservas.show', [
            'reserva' => $reserva,
            'otras' => $otras->take(5),
            'totalOtras' => $otras->count(),
            'ausencias' => $otras->filter(fn (Reserva $r) => $r->estado === EstadoReserva::NoPresentado)->count(),
        ]);
    }

    /** Confirmar, rechazar o cancelar una reserva. Vuelve a la página de origen. */
    public function cambiarEstado(Request $request, Reserva $reserva): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::in([
                EstadoReserva::Confirmada->value,
                EstadoReserva::Rechazada->value,
                EstadoReserva::Cancelada->value,
                EstadoReserva::NoPresentado->value,
            ])],
        ]);

        $nuevo = EstadoReserva::from($datos['estado']);

        try {
            $this->reservas->cambiarEstado($reserva, $nuevo);
        } catch (ValidationException $excepcion) {
            return back()->with('error', collect($excepcion->errors())->flatten()->first());
        }

        $cliente = $reserva->user->name ?? 'el cliente';

        return back()->with('exito', "Reserva de {$cliente} ({$reserva->fecha->format('d/m/Y')} {$reserva->hora}): "
            .mb_strtolower($nuevo->etiqueta()).'.');
    }

    /** Ocupación de cada turno abierto ese día (reservas pendientes o confirmadas). */
    private function ocupacion(Carbon $fecha, $delDia): array
    {
        $totalMesas = Mesa::where('activa', true)->count();
        $ocupacion = [];

        foreach ($this->disponibilidad->turnosDeFecha($fecha) as $nombre => [$inicio, $fin]) {
            $activas = $delDia->filter(fn (Reserva $r) => $r->turno === $nombre && $r->estado->ocupaMesa());
            $mesas = $this->disponibilidad->idsMesasOcupadas($fecha, $nombre)->unique()->count();

            $ocupacion[$nombre] = [
                'horario' => "{$inicio} – {$fin}",
                'reservas' => $activas->count(),
                'comensales' => $activas->sum('comensales'),
                'mesasOcupadas' => $mesas,
                'totalMesas' => $totalMesas,
                'porcentaje' => $totalMesas ? (int) round($mesas * 100 / $totalMesas) : 0,
            ];
        }

        return $ocupacion;
    }

    /**
     * Días para la tira de navegación, con número de reservas activas y pendientes.
     * Empieza hoy; si la fecha elegida queda fuera, la tira se centra en ella.
     */
    private function tiraDeDias(Carbon $fecha): array
    {
        $inicio = today();
        if ($fecha->lt($inicio) || $fecha->gt($inicio->copy()->addDays(self::DIAS_TIRA - 1))) {
            $inicio = $fecha->copy()->subDays(3);
        }
        $fin = $inicio->copy()->addDays(self::DIAS_TIRA - 1);

        // Una sola consulta para todos los contadores
        $reservas = Reserva::whereIn('estado', EstadoReserva::ocupantes())
            ->whereDate('fecha', '>=', $inicio->toDateString())
            ->whereDate('fecha', '<=', $fin->toDateString())
            ->get(['fecha', 'hora', 'estado']);

        $activas = $reservas->countBy(fn (Reserva $r) => $r->fecha->format('Y-m-d'));
        $pendientes = $reservas
            ->filter(fn (Reserva $r) => $r->estado === EstadoReserva::Pendiente && ! $r->yaPaso())
            ->countBy(fn (Reserva $r) => $r->fecha->format('Y-m-d'));

        $dias = [];
        for ($dia = $inicio->copy(); $dia->lte($fin); $dia->addDay()) {
            $clave = $dia->format('Y-m-d');
            $dias[] = [
                'fecha' => $clave,
                'diaSemana' => ucfirst($dia->locale('es')->isoFormat('ddd')),
                'numero' => $dia->day,
                'mes' => $dia->locale('es')->isoFormat('MMM'),
                'reservas' => $activas[$clave] ?? 0,
                'pendientes' => $pendientes[$clave] ?? 0,
                'cerrado' => $this->disponibilidad->motivoCierre($dia) !== null,
                'esHoy' => $dia->isToday(),
                'seleccionado' => $dia->isSameDay($fecha),
            ];
        }

        return $dias;
    }

    private function fechaDesdePeticion(?string $valor): Carbon
    {
        if ($valor) {
            try {
                $fecha = Carbon::createFromFormat('!Y-m-d', $valor);
                if ($fecha && $fecha->format('Y-m-d') === $valor) {
                    return $fecha;
                }
            } catch (Throwable) {
                // fecha mal escrita en la URL: se usa hoy
            }
        }

        return today();
    }
}
