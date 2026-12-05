<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Aplica el idioma que el usuario eligió en la cabecera (guardado en la sesión).
 * Si no eligió ninguno, se queda el idioma por defecto de la aplicación (APP_LOCALE).
 */
class EstablecerIdioma
{
    public function handle(Request $request, Closure $next): Response
    {
        $idioma = $request->session()->get('idioma');

        if (array_key_exists((string) $idioma, config('restaurante.idiomas'))) {
            App::setLocale($idioma);
        }

        return $next($request);
    }
}
