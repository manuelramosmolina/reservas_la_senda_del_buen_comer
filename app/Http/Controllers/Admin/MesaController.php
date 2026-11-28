<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MesaRequest;
use App\Models\Mesa;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MesaController extends Controller
{
    /** Mesas agrupadas por zona, con capacidad total. */
    public function index(): View
    {
        $mesas = Mesa::withCount('reservasFuturasActivas')
            ->orderBy('zona')
            ->orderBy('capacidad')
            ->orderBy('nombre')
            ->get()
            ->groupBy('zona');

        return view('admin.mesas.index', ['mesasPorZona' => $mesas]);
    }

    public function create(): View
    {
        return view('admin.mesas.form', ['mesa' => new Mesa(['zona' => 'interior', 'capacidad' => 4])]);
    }

    public function store(MesaRequest $request): RedirectResponse
    {
        $mesa = Mesa::create($request->validated() + ['activa' => true]);

        return redirect()->route('admin.mesas.index')->with('success', "Mesa {$mesa->nombre} creada.");
    }

    public function edit(Mesa $mesa): View
    {
        return view('admin.mesas.form', ['mesa' => $mesa]);
    }

    public function update(MesaRequest $request, Mesa $mesa): RedirectResponse
    {
        $mesa->update($request->validated());

        $mensaje = "Mesa {$mesa->nombre} actualizada.";
        if ($pendientes = $mesa->reservasFuturasActivas()->where('comensales', '>', $mesa->capacidad)->count()) {
            $mensaje .= " Atención: tiene {$pendientes} reserva(s) futura(s) con más comensales que su nueva capacidad.";
        }

        return redirect()->route('admin.mesas.index')->with('success', $mensaje);
    }

    /** Activa o desactiva la mesa. Una mesa inactiva no se asigna a nuevas reservas. */
    public function alternarActiva(Mesa $mesa): RedirectResponse
    {
        $mesa->update(['activa' => ! $mesa->activa]);

        if ($mesa->activa) {
            return back()->with('success', "Mesa {$mesa->nombre} activada.");
        }

        $mensaje = "Mesa {$mesa->nombre} desactivada: ya no se asignará a nuevas reservas.";
        if ($futuras = $mesa->reservasFuturasActivas()->count()) {
            $mensaje .= " Ojo: mantiene {$futuras} reserva(s) futura(s) ya asignadas; revísalas en el panel.";
        }

        return back()->with('success', $mensaje);
    }
}
