<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('restaurante.nombre_completo'))</title>

    {{-- Modo claro u oscuro antes de pintar nada, para que no parpadee:
         el que eligió el usuario con el botón o, si no eligió, el de su sistema --}}
    <script>
        (function () {
            var modo = null;
            try { modo = localStorage.getItem('senda-modo'); } catch (e) {}
            if (modo !== 'claro' && modo !== 'oscuro') {
                modo = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'oscuro' : 'claro';
            }
            document.documentElement.setAttribute('data-bs-theme', modo === 'oscuro' ? 'dark' : 'light');
        })();
    </script>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/apple-touch-icon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/senda.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

<a href="#contenido" class="visually-hidden-focusable position-absolute top-0 start-0 m-2 btn btn-cobre">Saltar al contenido</a>

<x-cabecera />

{{-- Las páginas con fotos a todo el ancho (portada, entrar, reservar) usan @section('ancho', 'completo') --}}
<main id="contenido" class="flex-grow-1 @unless (\Illuminate\Support\Facades\View::hasSection('ancho')) container py-4 py-lg-5 @endunless">
    @yield('content')
</main>

<x-pie />

{{-- Avisos flotantes (sesión cerrada, reserva enviada, errores...). Los de éxito se cierran solos --}}
@if (session('exito') || session('error'))
    <div class="toast-container position-fixed top-0 end-0 p-3 aviso-flotante">
        @if (session('exito'))
            <div class="toast align-items-center border-0 shadow" role="status" aria-live="polite" data-bs-delay="5000">
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center gap-2">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-success flex-shrink-0" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                        {{ session('exito') }}
                    </div>
                    <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="toast align-items-center border-0 shadow" role="alert" aria-live="assertive" data-bs-autohide="false">
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center gap-2">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-danger flex-shrink-0" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5M12 16.5v.01"/></svg>
                        {{ session('error') }}
                    </div>
                    <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
                </div>
            </div>
        @endif
    </div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/senda.js') }}"></script>
@stack('scripts')
</body>
</html>
