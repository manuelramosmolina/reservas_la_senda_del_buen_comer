<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistroRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function mostrarLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => __('Introduce tu correo electrónico.'),
            'email.email' => __('El correo no tiene un formato válido.'),
            'password.required' => __('Introduce tu contraseña.'),
        ]);

        if (! Auth::attempt($credenciales, $request->boolean('recordar'))) {
            return back()
                ->withErrors(['email' => __('Las credenciales no son correctas.')])
                ->onlyInput('email');
        }

        $request->session()->regenerate(); // evita fijación de sesión

        // Si no ha elegido idioma en esta visita, se usa el de su cuenta
        if (! $request->session()->has('idioma')) {
            $request->session()->put('idioma', $request->user()->idioma);
        }

        return redirect()->route('panel');
    }

    public function mostrarRegistro(): View
    {
        return view('auth.registro');
    }

    public function registrar(RegistroRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        // El rol nunca viene del formulario: todo registro público es "cliente"
        $usuario = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'telefono' => $datos['telefono'] ?? null,
            'password' => $datos['password'], // se cifra con el cast "hashed" del modelo
            'rol' => 'cliente',
            'idioma' => app()->getLocale(), // el idioma en el que estaba navegando
            'privacidad_aceptada_at' => now(), // prueba del consentimiento (art. 7 RGPD)
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        // Hasta que confirme su correo puede entrar y navegar, pero no reservar (middleware "verified")
        if (! $usuario->enviarVerificacion()) {
            return redirect()->route('verification.notice')
                ->with('error', __('Tu cuenta está creada, pero no hemos podido enviarte el email de confirmación. Pulsa «Reenviar el email» en unos minutos.'));
        }

        return redirect()->route('verification.notice')
            ->with('exito', __('¡Cuenta creada! Te hemos enviado un email para confirmar tu correo.'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio')->with('exito', __('Has cerrado sesión.'));
    }
}
