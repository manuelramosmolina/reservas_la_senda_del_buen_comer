@extends('layouts.app')

@section('title', __('Mis reservas').' · '.config('restaurante.nombre'))
@section('ancho', 'completo')

@section('content')
    {{-- Banda con foto, como en "Reservar mesa" --}}
    <section class="cabecera-foto">
        <picture>
            <source media="(max-width: 800px)" srcset="{{ asset('img/sala-800.jpg') }}">
            <img src="{{ asset('img/sala.jpg') }}" alt="" class="portada__imagen" style="object-position: center 45%">
        </picture>
        <div class="portada__velo"></div>
        <div class="container position-relative pb-4 d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
                <p class="antetitulo mb-2">{{ __('Tu mesa, cuando quieras') }}</p>
                <h1 class="titulo-grande mb-0">{{ __('Mis reservas') }}</h1>
            </div>
            <a href="{{ route('cliente.reservas.create') }}" class="btn btn-cobre btn-lg px-4">{{ __('Nueva reserva') }}</a>
        </div>
    </section>

    <div class="container py-5">

    <h2 class="h4 mb-3">{{ __('Próximas') }}</h2>
    @if ($proximas->isEmpty())
        <div class="alert alert-light border">
            {{ __('No tienes reservas próximas.') }}
            <a href="{{ route('cliente.reservas.create') }}">{{ __('Haz tu primera reserva') }}</a>.
        </div>
    @else
        @include('cliente.reservas._tabla', ['reservas' => $proximas, 'acciones' => true])
    @endif

    @if ($historial->isNotEmpty())
        <h2 class="h4 mt-5 mb-3">{{ __('Historial') }}</h2>
        @include('cliente.reservas._tabla', ['reservas' => $historial, 'acciones' => false])
    @endif
    </div>
@endsection
