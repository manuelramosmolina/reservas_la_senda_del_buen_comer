@extends('layouts.app')

@section('title', 'Acceso no permitido · '.config('restaurante.nombre'))

@section('content')
    @include('errors._contenido', [
        'codigo' => 403,
        'titulo' => 'No tienes permiso para ver esta página',
        'mensaje' => ($exception->getMessage() ?: 'Esta sección está reservada a otro tipo de usuario.')
            .' Si crees que es un error, inicia sesión con la cuenta adecuada.',
    ])
@endsection
