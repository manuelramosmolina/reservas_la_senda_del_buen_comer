@extends('layouts.app')

@section('title', 'Inicio · Camino de la Huerta')

@section('content')
    <div class="p-5 mb-4 bg-white rounded-3 border text-center">
        <h1 class="display-5 fw-bold">Restaurante Camino de la Huerta</h1>
        <p class="lead mb-4">Carnes a la brasa y cocina de mercado en Alomartes (Íllora, Granada).</p>

        @auth
            <a class="btn btn-warning btn-lg" href="{{ route('dashboard') }}">Ir a mi zona</a>
        @else
            <a class="btn btn-warning btn-lg" href="{{ route('registro') }}">Crear cuenta para reservar</a>
            <a class="btn btn-outline-dark btn-lg" href="{{ route('login') }}">Ya tengo cuenta</a>
        @endauth
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card h-100"><div class="card-body">
                <h2 class="h5">Horario</h2>
                <p class="mb-0 small">Martes a domingo, comidas y cenas.<br>Lunes cerrado.</p>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card h-100"><div class="card-body">
                <h2 class="h5">Dónde estamos</h2>
                <p class="mb-0 small">Carretera de Íllora 65, 18350 Alomartes (Granada).</p>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card h-100"><div class="card-body">
                <h2 class="h5">Reservas online</h2>
                <p class="mb-0 small">Elige fecha, turno y zona (interior o terraza).</p>
            </div></div>
        </div>
    </div>
@endsection
