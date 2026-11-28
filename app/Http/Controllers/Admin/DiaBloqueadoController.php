<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoReserva;
use App\Http\Controllers\Controller;
use App\Models\DiaBloqueado;
use App\Models\Reserva;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiaBloqueadoController extends Controller
{
    private const MAX_DIAS_POR_BLOQUEO = 60;

    public function index(): View
    {
        $proximos = DiaBloqueado::whereDate('fecha', '>=', today()->toDateString())->orderBy('fecha')->get();

        // Reservas activas en esos días, para avisar al admin
        $reservasPorDia = collect();
        if ($proximos->isNotEmpty()) {
            $reservasPorDia = Reserva::whereIn('estado', EstadoReserva::ocupantes())
                ->whereDate('fecha', '>=', $proximos->first()->fecha->toDateString())
                ->whereDate('fecha', '<=', $proximos->last()->fecha->toDateString())
                ->get()
                ->countBy(fn (Reserva $r) => $r->fecha->format('Y-m-d'));
        }

        return view('admin.dias.index', [
            'proximos' => $proximos,
            'reservasPorDia' => $reservasPorDia,
            'hoy' => today()->toDateString(),
        ]);
    }

    /** Bloquea un día o un rango de días (vacaciones). */
    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'desde' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'hasta' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:desde'],
            'motivo' => ['nullable', 'string', 'max:100'],
        ], [
            'desde.required' => 'Elige el día que quieres cerrar.',
            'desde.date_format' => 'La fecha no es válida.',
            'desde.after_or_equal' => 'No se pueden cerrar días pasados.',
            'hasta.date_format' => 'La fecha final no es válida.',
            'hasta.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
            'motivo.max' => 'El motivo no puede superar los 100 caracteres.',
        ]);

        $desde = Carbon::createFromFormat('!Y-m-d', $datos['desde']);
        $hasta = isset($datos['hasta']) ? Carbon::createFromFormat('!Y-m-d', $datos['hasta']) : $desde->copy();

        if ($desde->diffInDays($hasta) + 1 > self::MAX_DIAS_POR_BLOQUEO) {
            return back()->withInput()->withErrors([
                'hasta' => 'Como máximo se pueden cerrar '.self::MAX_DIAS_POR_BLOQUEO.' días de una vez.',
            ]);
        }

        $creados = 0;
        foreach (CarbonPeriod::create($desde, $hasta) as $dia) {
            if (! DiaBloqueado::whereDate('fecha', $dia->toDateString())->exists()) {
                DiaBloqueado::create(['fecha' => $dia->toDateString(), 'motivo' => $datos['motivo'] ?? null]);
                $creados++;
            }
        }

        // No se cancelan reservas automáticamente: se avisa para que el admin decida
        $afectadas = Reserva::whereIn('estado', EstadoReserva::ocupantes())
            ->whereDate('fecha', '>=', $desde->toDateString())
            ->whereDate('fecha', '<=', $hasta->toDateString())
            ->count();

        $mensaje = $creados === 0
            ? 'Esos días ya estaban cerrados.'
            : "Cerrados {$creados} día(s). Ya no se aceptan reservas en esas fechas.";
        if ($afectadas) {
            $mensaje .= " Atención: hay {$afectadas} reserva(s) activa(s) en esos días; revísalas y avisa a los clientes.";
        }

        return redirect()->route('admin.dias.index')->with($afectadas ? 'error' : 'success', $mensaje);
    }

    public function destroy(DiaBloqueado $diaBloqueado): RedirectResponse
    {
        $fecha = $diaBloqueado->fecha->format('d/m/Y');
        $diaBloqueado->delete();

        return back()->with('success', "El {$fecha} vuelve a estar abierto para reservas.");
    }
}
