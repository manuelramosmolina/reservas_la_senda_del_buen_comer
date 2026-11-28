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
    public function __construct(
        private ReservaService $reservas,
        private DisponibilidadService $disponibilidad,
    ) {
    }

    /** Panel: reservas de un día, ocupación por turno y pendientes de revisar. */
    public function index(Request $request): View
    {
        $fecha = $this->fechaDesdeRequest($request->query('fecha'));
        $turno = in_array($request->query('turno'), ['comida', 'cena'], true) ? $request->query('turno') : null;
        $estado = EstadoReserva::tryFrom((string) $request->query('estado'));

        $reservasDia = Reserva::with(['user', 'mesas'])
            ->whereDate('fecha', $fecha->toDateString())
            ->when($turno, fn ($q) => $q->where('turno', $turno))
            ->when($estado, fn ($q) => $q->where('estado', $estado->value))
            ->orderByRaw("CASE turno WHEN 'comida' THEN 0 ELSE 1 END")
            ->orderBy('hora')
            ->get();

        // Ocupación de cada turno (solo reservas pendientes o confirmadas)
        $totalMesas = Mesa::where('activa', true)->count();
        $ocupacion = [];
        foreach ($this->disponibilidad->turnosDeFecha($fecha) as $nombre => [$inicio, $fin]) {
            $activas = Reserva::whereDate('fecha', $fecha->toDateString())
                ->where('turno', $nombre)
                ->whereIn('estado', EstadoReserva::ocupantes());

            $ocupacion[$nombre] = [
                'horario' => "{$inicio} – {$fin}",
                'reservas' => (clone $activas)->count(),
                'comensales' => (int) (clone $activas)->sum('comensales'),
                'mesasOcupadas' => $this->disponibilidad->mesasOcupadasIds($fecha, $nombre)->unique()->count(),
                'totalMesas' => $totalMesas,
            ];
        }

        // Todas las reservas futuras que esperan respuesta del restaurante
        $pendientes = Reserva::with('user')
            ->where('estado', EstadoReserva::Pendiente->value)
            ->whereDate('fecha', '>=', today()->toDateString())
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();

        return view('admin.dashboard', [
            'fecha' => $fecha,
            'motivoCierre' => $this->disponibilidad->motivoCierre($fecha),
            'reservasDia' => $reservasDia,
            'ocupacion' => $ocupacion,
            'pendientes' => $pendientes,
            'filtroTurno' => $turno,
            'filtroEstado' => $estado,
        ]);
    }

    /** Confirmar, rechazar o cancelar una reserva. */
    public function cambiarEstado(Request $request, Reserva $reserva): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::in([
                EstadoReserva::Confirmada->value,
                EstadoReserva::Rechazada->value,
                EstadoReserva::Cancelada->value,
            ])],
        ]);

        $nuevo = EstadoReserva::from($datos['estado']);

        try {
            $this->reservas->cambiarEstado($reserva, $nuevo);
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }

        $cliente = $reserva->user->name ?? 'el cliente';

        return back()->with('success', "Reserva de {$cliente} ({$reserva->fecha->format('d/m/Y')} {$reserva->hora}): "
            .mb_strtolower($nuevo->etiqueta()).'.');
    }

    private function fechaDesdeRequest(?string $valor): Carbon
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
