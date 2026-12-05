<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Cambia el idioma de la web y vuelve a la página en la que estaba el usuario. */
class IdiomaController extends Controller
{
    public function __invoke(Request $request, string $idioma): RedirectResponse
    {
        $request->session()->put('idioma', $idioma);

        // Si tiene sesión, se guarda también en su cuenta para enviarle los emails en ese idioma
        $request->user()?->update(['idioma' => $idioma]);

        return redirect()->back(fallback: route('inicio'));
    }
}
