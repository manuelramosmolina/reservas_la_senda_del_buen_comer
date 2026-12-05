{{-- Página independiente: no usa el layout porque el error puede venir de la base de datos o de la sesión --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Error del servidor') }} · {{ config('restaurante.nombre') }}</title>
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
    <link rel="icon" type="image/png" href="/img/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/senda.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center min-vh-100">
    <main class="container text-center py-5">
        <p class="display-1 fw-bold text-cobre mb-0">500</p>
        <h1 class="titulo-grande mb-3">{{ __('Algo ha fallado en el servidor') }}</h1>
        <p class="text-muted mb-4">{{ __('No es culpa tuya. Prueba de nuevo en unos minutos o llámanos al :telefono para reservar.', ['telefono' => config('restaurante.telefono')]) }}</p>
        <a href="/" class="btn btn-cobre px-4">{{ __('Volver a la portada') }}</a>
    </main>
</body>
</html>
