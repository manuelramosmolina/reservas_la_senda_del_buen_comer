<?php

use App\Http\Controllers\Admin\ReservaController as AdminReservaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Cliente\ReservaController;
use Illuminate\Support\Facades\Route;

// ---------- Públicas ----------
Route::view('/', 'inicio')->name('inicio');

// ---------- Solo invitados (sin sesión) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1') // máx. 5 intentos por minuto
        ->name('login.post');

    Route::get('/registro', [AuthController::class, 'showRegister'])->name('registro');
    Route::post('/registro', [AuthController::class, 'register'])->name('registro.post');
});

// ---------- Usuario con sesión ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Redirige según el rol
    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->esAdmin() ? 'admin.dashboard' : 'cliente.dashboard');
    })->name('dashboard');

    // Zona del cliente: sus reservas
    Route::get('/mis-reservas', [ReservaController::class, 'index'])->name('cliente.dashboard');
    Route::get('/reservas/nueva', [ReservaController::class, 'create'])->name('cliente.reservas.create');
    Route::post('/reservas', [ReservaController::class, 'store'])->name('cliente.reservas.store');
    Route::patch('/reservas/{reserva}/cancelar', [ReservaController::class, 'cancelar'])
        ->name('cliente.reservas.cancelar');
});

// ---------- Solo administradores ----------
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Reservas de un día (por defecto hoy) + pendientes de revisar
        Route::get('/', [AdminReservaController::class, 'index'])->name('dashboard');
        Route::patch('/reservas/{reserva}/estado', [AdminReservaController::class, 'cambiarEstado'])
            ->name('reservas.estado');
    });
