@extends('layouts.app')

@section('title', __('Sesión caducada').' · '.config('restaurante.nombre'))

@section('content')
    @include('errors._contenido', [
        'codigo' => 419,
        'titulo' => __('La página ha caducado'),
        'mensaje' => __('Ha pasado demasiado tiempo desde que abriste el formulario y, por seguridad, no se ha enviado. Vuelve a la página, recárgala y envíalo de nuevo.'),
        'recargar' => true,
    ])
@endsection
