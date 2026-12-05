@extends('layouts.app')

@section('title', __('Inicio').' · '.config('restaurante.nombre'))
@section('ancho', 'completo')

@section('content')
    @php
        // El administrador no reserva: sus botones llevan al panel
        $urlReservar = auth()->user()?->esAdmin() ? route('admin.agenda') : route('cliente.reservas.create');
    @endphp

    {{-- ===== Portada ===== --}}
    <section class="portada">
        <picture>
            <source media="(max-width: 800px)" srcset="{{ asset('img/portada-800.jpg') }}">
            <img src="{{ asset('img/portada.jpg') }}" alt="" class="portada__imagen">
        </picture>
        <div class="portada__velo"></div>
        <div class="container position-relative pb-5 pt-5 mb-lg-4">
            <div class="portada__texto">
                <p class="antetitulo mb-3">{{ __('Alomartes · Granada') }}</p>
                <h1 class="mb-3">{{ __('Carnes a la brasa y cocina de mercado') }}</h1>
                <p class="fs-5 mb-4">{{ __('Fuego de leña, producto de la tierra y una mesa sin prisas. Reserva en un minuto y te confirmamos por correo.') }}</p>
                <div class="d-grid gap-3 d-sm-flex">
                    @if (auth()->user()?->esAdmin())
                        <a class="btn btn-cobre btn-lg px-4" href="{{ route('admin.agenda') }}">{{ __('Ir al panel') }}</a>
                    @else
                        <a class="btn btn-cobre btn-lg px-4" href="{{ route('cliente.reservas.create') }}">{{ __('Reservar mesa') }}</a>
                    @endif
                    <a class="btn btn-claro btn-lg px-4" href="#casa">{{ __('Conoce la casa') }}</a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== La casa ===== --}}
    <section id="casa" class="container py-5 mt-lg-4">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <h2 class="titulo-grande mb-0">{{ __('La casa') }}</h2>
            <p class="text-body-secondary mb-0" style="max-width: 29rem">{{ __('Una sala con la cocina a la vista, una bodega para elegir sin prisa y una terraza para las noches de verano.') }}</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><x-foto foto="chuleton-parrilla" :alt="__('Chuletón trinchado junto a la parrilla con las brasas encendidas')" :titulo="__('La brasa')" clase="foto-casa" /></div>
            <div class="col-md-4"><x-foto foto="bodega" :alt="__('Bodega con botelleros de madera')" :titulo="__('La bodega')" clase="foto-casa" /></div>
            <div class="col-md-4"><x-foto foto="terraza" :alt="__('Terraza al anochecer con velas')" :titulo="__('La terraza')" clase="foto-casa" /></div>
        </div>
    </section>

    {{-- ===== Para compartir ===== --}}
    <section class="container pb-5">
        <h2 class="titulo-grande mb-3">{!! __('Para compartir,<br><em>al centro de la mesa</em>') !!}</h2>
        <p class="fs-5 text-body-secondary mb-4" style="max-width: 48rem">{{ __('Platos pensados para pedir varios y probar de todo. Ideal para grupos: reserva online para hasta :max personas.', ['max' => config('restaurante.max_comensales')]) }}</p>
        <a href="{{ $urlReservar }}" class="enlace-subrayado">{{ __('Reservar para un grupo') }}</a>
    </section>

    <section class="container pb-5">
        <x-foto foto="mesa-compartir" :alt="__('Mesa de madera con platos para compartir, pan y velas')" clase="foto-panoramica" tamanos="100vw" />
    </section>

    {{-- ===== Platos ===== --}}
    <section class="container pb-5" aria-label="{{ __('Algunos platos') }}}}">
        <div class="row g-4">
            <div class="col-md-4"><x-foto foto="chuleton-pizarra" :alt="__('Chuletón a la brasa sobre pizarra')" :titulo="__('Chuletón a la brasa')" clase="foto-alta" /></div>
            <div class="col-md-4"><x-foto foto="verduras-brasa" :alt="__('Verduras a la brasa sobre salsa de pimiento con avellanas')" :titulo="__('Verduras de la huerta a la brasa')" clase="foto-alta" /></div>
            <div class="col-md-4"><x-foto foto="postre-emplatado" :alt="__('Cocinero emplatando un postre')" :titulo="__('Postres de la casa')" clase="foto-alta" /></div>
        </div>
    </section>

    {{-- ===== Sobremesa ===== --}}
    <section class="container py-5 mb-lg-4">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <x-foto foto="sobremesa" :alt="__('Postre flambeado y copa de vino junto a la cocina')" clase="foto-natural" tamanos="(min-width: 992px) 520px, 100vw" />
            </div>
            <div class="col-lg-6">
                <h2 class="titulo-grande mb-3">{!! __('Quédate a la <em>sobremesa</em>') !!}</h2>
                <p class="fs-5 text-body-secondary mb-4">{{ __('Aquí nadie te mete prisa. Cocina a la vista, fuego de leña y un postre para alargar la noche. Reserva tu mesa y ven a disfrutar sin mirar el reloj.') }}</p>
                <a class="btn btn-cobre btn-lg px-4" href="{{ $urlReservar }}">{{ __('Reservar mesa') }}</a>
            </div>
        </div>
    </section>
@endsection
