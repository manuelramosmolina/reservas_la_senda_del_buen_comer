@extends('layouts.app')

@section('title', 'Sesión caducada · '.config('restaurante.nombre'))

@section('content')
    @include('errors._contenido', [
        'codigo' => 419,
        'titulo' => 'La página ha caducado',
        'mensaje' => 'Ha pasado demasiado tiempo desde que abriste el formulario y, por seguridad, no se ha enviado. '
            .'Vuelve a la página, recárgala y envíalo de nuevo.',
        'recargar' => true,
    ])
@endsection
