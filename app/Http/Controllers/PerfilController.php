<?php

namespace App\Http\Controllers;

use App\Http\Requests\PerfilRequest;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Perfil del usuario: permite ejercer desde la propia aplicación los derechos
 * de rectificación, portabilidad y supresión que recoge la política de privacidad.
 */
class PerfilController extends Controller
{
    public function show(Request $request): View
    {
        return view('perfil.show', ['usuario' => $request->user()]);
    }

    /** Rectificación: nombre, email y teléfono. */
    public function actualizarDatos(PerfilRequest $request): RedirectResponse
    {
        $usuario = $request->user();
        $usuario->fill($request->validated());

        // Si cambia el correo, hay que volver a confirmarlo antes de reservar
        $cambiaEmail = $usuario->isDirty('email');
        if ($cambiaEmail) {
            $usuario->email_verified_at = null;
        }
        $usuario->save();

        if ($cambiaEmail) {
            $usuario->enviarVerificacion();

            return back()->with('exito', __('Tus datos se han actualizado. Te hemos enviado un email para confirmar el nuevo correo.'));
        }

        return back()->with('exito', __('Tus datos se han actualizado.'));
    }

    /** Cambio de contraseña: exige la actual. */
    public function cambiarPassword(Request $request): RedirectResponse
    {
        $request->validateWithBag('password', [
            'password_actual' => ['required', 'current_password'],
            'password' => ['required', 'string', 'confirmed', 'different:password_actual', Password::defaults()],
        ], [
            'password_actual.required' => __('Introduce tu contraseña actual.'),
            'password_actual.current_password' => __('La contraseña actual no es correcta.'),
            'password.required' => __('Introduce la nueva contraseña.'),
            'password.min' => __('La nueva contraseña debe tener al menos 8 caracteres.'),
            'password.confirmed' => __('Las contraseñas nuevas no coinciden.'),
            'password.different' => __('La nueva contraseña debe ser distinta de la actual.'),
        ]);

        // Se cifra con el cast "hashed" del modelo
        $request->user()->update(['password' => $request->input('password')]);

        return back()->with('exito', __('Tu contraseña se ha cambiado.'));
    }

    /** Portabilidad: descarga de los datos del usuario y su historial en JSON. */
    public function exportar(Request $request): JsonResponse
    {
        $usuario = $request->user();

        $datos = [
            'generado' => now()->toIso8601String(),
            'usuario' => [
                'nombre' => $usuario->name,
                'email' => $usuario->email,
                'telefono' => $usuario->telefono,
                'rol' => $usuario->rol,
                'cuenta_creada' => $usuario->created_at?->toIso8601String(),
                'privacidad_aceptada' => $usuario->privacidad_aceptada_at?->toIso8601String(),
            ],
            'reservas' => $usuario->reservas()->with('mesas')->orderBy('fecha')->get()
                ->map(fn (Reserva $r) => [
                    'fecha' => $r->fecha->format('Y-m-d'),
                    'turno' => $r->turno,
                    'hora' => $r->hora,
                    'comensales' => $r->comensales,
                    'zona' => $r->zona,
                    'mesas' => $r->mesas->pluck('nombre')->all(),
                    'estado' => $r->estado->etiqueta(),
                    'notas' => $r->notas,
                    'creada' => $r->created_at?->toIso8601String(),
                ])->all(),
        ];

        return response()
            ->json($datos, 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            ->header('Content-Disposition', 'attachment; filename="mis-datos-reservas.json"');
    }

    /** Supresión: borra la cuenta y, en cascada, sus reservas (las mesas quedan libres). */
    public function borrarCuenta(Request $request): RedirectResponse
    {
        $request->validateWithBag('borrar', [
            'password_confirmar' => ['required', 'current_password'],
        ], [
            'password_confirmar.required' => __('Introduce tu contraseña para confirmar.'),
            'password_confirmar.current_password' => __('La contraseña no es correcta.'),
        ]);

        $usuario = $request->user();

        // El restaurante no puede quedarse sin nadie que gestione el panel
        if ($usuario->esAdmin() && User::where('rol', 'admin')->count() <= 1) {
            return back()->with('error', __('Eres el único administrador: crea otro administrador antes de borrar tu cuenta.'));
        }

        Auth::logout();
        $usuario->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio')->with('exito', __('Tu cuenta y tus reservas se han borrado.'));
    }
}
