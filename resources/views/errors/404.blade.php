@extends('layouts.app')

@section('title', __('Página no encontrada').' · '.config('restaurante.nombre'))

@section('content')
    @include('errors._contenido', [
        'codigo' => 404,
        'titulo' => __('No encontramos esta página'),
        'mensaje' => __('Puede que la dirección esté mal escrita o que la página ya no exista.'),
    ])
@endsection
