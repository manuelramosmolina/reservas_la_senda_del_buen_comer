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
            'email.required' => 'Introduce tu correo electrónico.',
            'email.email' => 'El correo no tiene un formato válido.',
            'password.required' => 'Introduce tu contraseña.',
        ]);

        if (! Auth::attempt($credenciales, $request->boolean('recordar'))) {
            return back()
                ->withErrors(['email' => 'Las credenciales no son correctas.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate(); // evita fijación de sesión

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
            'privacidad_aceptada_at' => now(), // prueba del consentimiento (art. 7 RGPD)
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('panel')->with('exito', '¡Cuenta creada! Ya puedes hacer tu reserva.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio')->with('exito', 'Has cerrado sesión.');
    }
}
