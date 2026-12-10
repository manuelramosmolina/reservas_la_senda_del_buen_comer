<?php

use App\Http\Controllers\Admin\DiaBloqueadoController;
use App\Http\Controllers\Admin\MesaController;
use App\Http\Controllers\Admin\ReservaController as AdminReservaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Cliente\ReservaController;
use App\Http\Controllers\IdiomaController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\VerificacionEmailController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ---------- Públicas ----------
Route::view('/', 'inicio')->name('inicio');

// Textos legales (LSSI y RGPD)
Route::view('/aviso-legal', 'legal.aviso')->name('legal.aviso');
Route::view('/privacidad', 'legal.privacidad')->name('legal.privacidad');
Route::view('/cookies', 'legal.cookies')->name('legal.cookies');

// Idioma de la web (selector ES | EN de la cabecera)
Route::get('/idioma/{idioma}', IdiomaController::class)
    ->whereIn('idioma', array_keys(config('restaurante.idiomas')))
    ->name('idioma');

// ---------- Solo invitados (sin sesión) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1') // máx. 5 intentos por minuto
        ->name('login.post');

    Route::get('/registro', [AuthController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registrar'])->name('registro.post');
});

// ---------- Usuario con sesión ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Confirmación del correo (los nombres de ruta son los que espera Laravel)
    Route::get('/email/verificar', [VerificacionEmailController::class, 'aviso'])->name('verification.notice');
    Route::get('/email/verificar/{id}/{hash}', [VerificacionEmailController::class, 'verificar'])
        ->middleware(['signed', 'throttle:6,1']) // enlace firmado: no se puede falsificar y caduca
        ->name('verification.verify');
    Route::post('/email/reenviar', [VerificacionEmailController::class, 'reenviar'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // Perfil: derechos de rectificación, portabilidad y supresión (RGPD)
    Route::get('/perfil', [PerfilController::class, 'show'])->name('perfil.show');
    Route::put('/perfil', [PerfilController::class, 'actualizarDatos'])->name('perfil.datos');
    Route::put('/perfil/password', [PerfilController::class, 'cambiarPassword'])->name('perfil.password');
    Route::get('/perfil/mis-datos', [PerfilController::class, 'exportar'])->name('perfil.exportar');
    Route::delete('/perfil', [PerfilController::class, 'borrarCuenta'])->name('perfil.borrar');

    // Redirige según el rol
    Route::get('/panel', function (Request $request) {
        return redirect()->route($request->user()->esAdmin() ? 'admin.agenda' : 'cliente.reservas.index');
    })->name('panel');

    // Zona del cliente: sus reservas
    Route::get('/mis-reservas', [ReservaController::class, 'index'])->name('cliente.reservas.index');
    // Para reservar hay que haber confirmado el correo
    Route::middleware('verified')->group(function () {
        Route::get('/reservas/nueva', [ReservaController::class, 'create'])->name('cliente.reservas.create');
        Route::post('/reservas', [ReservaController::class, 'store'])->name('cliente.reservas.store');
    });
    Route::patch('/reservas/{reserva}/cancelar', [ReservaController::class, 'cancelar'])
        ->name('cliente.reservas.cancelar');
});

// ---------- Solo administradores ----------
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Reservas de un día (por defecto hoy) + pendientes de revisar
        Route::get('/', [AdminReservaController::class, 'index'])->name('agenda');
        Route::get('/reservas/{reserva}', [AdminReservaController::class, 'show'])->name('reservas.show');
        Route::patch('/reservas/{reserva}/estado', [AdminReservaController::class, 'cambiarEstado'])
            ->name('reservas.estado');

        // Mesas: no se borran (tienen historial de reservas), se desactivan
        Route::resource('mesas', MesaController::class)->except(['show', 'destroy']);
        Route::patch('/mesas/{mesa}/activa', [MesaController::class, 'alternarActiva'])->name('mesas.activa');

        // Días cerrados (vacaciones, festivos, eventos privados)
        Route::get('/dias-cerrados', [DiaBloqueadoController::class, 'index'])->name('dias.index');
        Route::post('/dias-cerrados', [DiaBloqueadoController::class, 'store'])->name('dias.store');
        Route::delete('/dias-cerrados/{diaBloqueado}', [DiaBloqueadoController::class, 'destroy'])->name('dias.destroy');
    });
