<?php

use App\Http\Controllers\AuthController;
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

    // Zona del cliente (en el paso 4 aquí irán las reservas)
    Route::view('/mis-reservas', 'cliente.dashboard')->name('cliente.dashboard');
});

// ---------- Solo administradores ----------
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');
    });
