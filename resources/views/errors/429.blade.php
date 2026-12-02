@extends('layouts.app')

@section('title', 'Demasiados intentos · '.config('restaurante.nombre'))

@section('content')
    @include('errors._contenido', [
        'codigo' => 429,
        'titulo' => 'Demasiados intentos',
        'mensaje' => 'Por seguridad hemos bloqueado los intentos durante un momento. Espera un minuto y vuelve a probar.',
        'recargar' => true,
    ])
@endsection
