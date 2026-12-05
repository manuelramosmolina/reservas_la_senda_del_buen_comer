<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Confirmación del correo electrónico tras el registro. */
class VerificacionEmailController extends Controller
{
    /** Pantalla «Revisa tu correo». */
    public function aviso(Request $request): View|RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('panel');
        }

        return view('auth.verificar-email');
    }

    /** Enlace del email: comprueba la firma y que el enlace es de este usuario, y marca el correo como confirmado. */
    public function verificar(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        $destino = $request->user()->esAdmin() ? 'panel' : 'cliente.reservas.create';

        return redirect()->route($destino)->with('exito', __('Correo confirmado. Ya puedes reservar mesa.'));
    }

    /** Vuelve a enviar el email (limitado a 6 veces por minuto en la ruta). */
    public function reenviar(Request $request): RedirectResponse
    {
        $usuario = $request->user();

        if ($usuario->hasVerifiedEmail()) {
            return redirect()->route('panel');
        }

        if (! $usuario->enviarVerificacion()) {
            return back()->with('error', __('No hemos podido enviar el email. Inténtalo de nuevo en unos minutos.'));
        }

        return back()->with('exito', __('Te hemos enviado otro email de confirmación.'));
    }
}
