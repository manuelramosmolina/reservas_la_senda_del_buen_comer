@extends('layouts.app')

@section('title', __('Acceso no permitido').' · '.config('restaurante.nombre'))

@section('content')
    @include('errors._contenido', [
        'codigo' => 403,
        'titulo' => __('No tienes permiso para ver esta página'),
        'mensaje' => __($exception->getMessage() ?: 'Esta sección está reservada a otro tipo de usuario.')
            .' '.__('Si crees que es un error, inicia sesión con la cuenta adecuada.'),
    ])
@endsection
