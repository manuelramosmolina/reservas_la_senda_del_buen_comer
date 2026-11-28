@extends('layouts.app')

@section('title', 'Mis reservas · Camino de la Huerta')

@section('content')
    <h1 class="h3 mb-3">Hola, {{ auth()->user()->name }}</h1>
    <div class="alert alert-info">
        Zona de cliente. En el siguiente paso aquí podrás crear reservas y ver las tuyas.
    </div>
@endsection
