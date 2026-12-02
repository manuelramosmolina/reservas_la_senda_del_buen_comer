@extends('layouts.app')

@section('title', 'Página no encontrada · '.config('restaurante.nombre'))

@section('content')
    @include('errors._contenido', [
        'codigo' => 404,
        'titulo' => 'No encontramos esta página',
        'mensaje' => 'Puede que la dirección esté mal escrita o que la página ya no exista.',
    ])
@endsection
