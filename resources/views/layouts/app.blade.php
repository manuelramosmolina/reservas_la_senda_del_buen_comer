<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Restaurante Camino de la Huerta')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('inicio') }}">Camino de la Huerta</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('inicio') }}">Inicio</a></li>
                @auth
                    @if (auth()->user()->esAdmin())
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">Reservas</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs('admin.mesas.*')) active @endif" href="{{ route('admin.mesas.index') }}">Mesas</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs('admin.dias.*')) active @endif" href="{{ route('admin.dias.index') }}">Días cerrados</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('cliente.reservas.create') }}">Reservar</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('cliente.dashboard') }}">Mis reservas</a></li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Entrar</a></li>
                    <li class="nav-item"><a class="btn btn-warning btn-sm" href="{{ route('registro') }}">Registrarse</a></li>
                @else
                    <li class="nav-item">
                        <a class="nav-link @if (request()->routeIs('perfil.*')) active @endif" href="{{ route('perfil.show') }}"
                           title="Mi perfil">{{ auth()->user()->name }}</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Salir</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<footer class="bg-dark text-light py-3 mt-auto">
    <div class="container small text-center">
        <div>Restaurante Camino de la Huerta · Carretera de Íllora 65, Alomartes (Granada)</div>
        <nav class="my-1" aria-label="Información legal">
            <a href="{{ route('legal.aviso') }}" class="link-light link-underline-opacity-0 mx-2">Aviso legal</a>
            <a href="{{ route('legal.privacidad') }}" class="link-light link-underline-opacity-0 mx-2">Privacidad</a>
            <a href="{{ route('legal.cookies') }}" class="link-light link-underline-opacity-0 mx-2">Cookies</a>
        </nav>
        <div class="text-secondary">Proyecto de fin de grado DAW · datos de ejemplo</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Abre el calendario al pulsar en cualquier parte de un campo de fecha
    // (por defecto algunos navegadores solo lo abren desde el icono).
    document.addEventListener('click', function (e) {
        const campo = e.target.closest('input[type="date"]');
        if (campo && typeof campo.showPicker === 'function') {
            try { campo.showPicker(); } catch (err) { /* navegador sin soporte: se escribe a mano */ }
        }
    });
</script>
@stack('scripts')
</body>
</html>
