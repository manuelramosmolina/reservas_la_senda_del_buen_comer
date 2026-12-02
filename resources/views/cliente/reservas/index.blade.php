@extends('layouts.app')

@section('title', 'Mis reservas · '.config('restaurante.nombre'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Mis reservas</h1>
        <a href="{{ route('cliente.reservas.create') }}" class="btn btn-warning">Nueva reserva</a>
    </div>

    <h2 class="h5 mt-4">Próximas</h2>
    @if ($proximas->isEmpty())
        <div class="alert alert-light border">
            No tienes reservas próximas.
            <a href="{{ route('cliente.reservas.create') }}">Haz tu primera reserva</a>.
        </div>
    @else
        @include('cliente.reservas._tabla', ['reservas' => $proximas, 'acciones' => true])
    @endif

    @if ($historial->isNotEmpty())
        <h2 class="h5 mt-5">Historial</h2>
        @include('cliente.reservas._tabla', ['reservas' => $historial, 'acciones' => false])
    @endif
@endsection
