@extends('layouts.app')

@section('title', __('Demasiados intentos').' · '.config('restaurante.nombre'))

@section('content')
    @include('errors._contenido', [
        'codigo' => 429,
        'titulo' => __('Demasiados intentos'),
        'mensaje' => __('Por seguridad hemos bloqueado los intentos durante un momento. Espera un minuto y vuelve a probar.'),
        'recargar' => true,
    ])
@endsection
