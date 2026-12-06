<?php

namespace App\Http\Controllers\Cliente;

use App\Enums\EstadoReserva;
use App\Http\Controllers\Controller;
use App\Http\Requests\CrearReservaRequest;
use App\Models\DiaBloqueado;
use App\Models\Reserva;
use App\Services\DisponibilidadService;
use App\Services\ReservaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservaController extends Controller
{
    public function __construct(
        private ReservaService $reservas,
        private DisponibilidadService $disponibilidad,
    ) {
    }

    /** Listado de las reservas del cliente: próximas e historial. */
    public function index(Request $request): View
    {
        $todas = $request->user()->reservas()->with('mesas')->get();
        $hoy = today();

        $proximas = $todas
            ->filter(fn (Reserva $r) => $r->fecha->gte($hoy))
            ->sortBy(fn (Reserva $r) => $r->fecha->format('Y-m-d').' '.$r->hora);

        $historial = $todas
            ->filter(fn (Reserva $r) => $r->fecha->lt($hoy))
            ->sortByDesc(fn (Reserva $r) => $r->fecha->format('Y-m-d').' '.$r->hora);

        return view('cliente.reservas.index', compact('proximas', 'historial'));
    }

    /** Formulario de nueva reserva. */
    public function create(): View
    {
        $hoy = today();
        $limite = $hoy->copy()->addDays(config('restaurante.dias_antelacion'));

        // Datos para que el formulario solo ofrezca turnos y horas válidos
        $bloqueados = DiaBloqueado::whereBetween('fecha', [$hoy->toDateString(), $limite->toDateString()])
            ->get()
            ->map(fn (DiaBloqueado $d) => $d->fecha->format('Y-m-d'))
            ->values();

        // Fecha sugerida: el primer día abierto a partir de hoy al que aún le queden horas
        // (si hoy ya no da tiempo a reservar, se propone el siguiente día abierto)
        $sugerida = $hoy->copy();
        while ($sugerida->lte($limite) && ! $this->disponibilidad->quedanHoras($sugerida)) {
            $sugerida->addDay();
        }

        return view('cliente.reservas.crear', [
            'fechaSugerida' => $sugerida->lte($limite) ? $sugerida->toDateString() : '',
            'fechaMin' => $hoy->toDateString(),
            'fechaMax' => $limite->toDateString(),
            // Para hoy solo se ofrecen las horas a partir de esta (ahora + margen mínimo)
            'horaMinimaHoy' => $this->disponibilidad->horaMinimaHoy(),
            'horarios' => config('restaurante.horarios'),
            'diasCerrados' => config('restaurante.dias_cerrados'),
            'bloqueados' => $bloqueados,
            'zonas' => config('restaurante.zonas'),
            'maxComensales' => config('restaurante.max_comensales'),
        ]);
    }

    /** Guarda la reserva. Si no hay mesa o incumple una regla, ReservaService
     *  lanza ValidationException y Laravel vuelve al formulario con el error. */
    public function store(CrearReservaRequest $request): RedirectResponse
    {
        $reserva = $this->reservas->crear($request->user(), $request->validated());

        return redirect()
            ->route('cliente.reservas.index')
            ->with('exito', __('Reserva enviada para el :fecha a las :hora. Te avisaremos cuando el restaurante la confirme.', [
                'fecha' => $reserva->fecha->format('d/m/Y'),
                'hora' => $reserva->hora,
            ]));
    }

    /** Cancela una reserva propia. */
    public function cancelar(Request $request, Reserva $reserva): RedirectResponse
    {
        // Un cliente solo puede tocar sus propias reservas
        abort_unless($reserva->user_id === $request->user()->id, 403);

        if (! $reserva->esCancelable()) {
            return back()->with('error', __('Esta reserva ya no se puede cancelar online (solo hasta :horas horas antes). Llámanos al :telefono.', [
                'horas' => config('restaurante.horas_minimas_cancelacion'),
                'telefono' => config('restaurante.telefono'),
            ]));
        }

        $this->reservas->cambiarEstado($reserva, EstadoReserva::Cancelada);

        return back()->with('exito', __('Reserva cancelada.'));
    }
}
