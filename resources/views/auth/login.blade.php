@extends('layouts.app')

@section('title', __('Entrar').' · '.config('restaurante.nombre'))

@section('content')
<div class="row g-5 align-items-stretch justify-content-center">
    <div class="col-lg-6 d-none d-lg-block">
        <x-foto foto="sala" :alt="__('Sala del restaurante con mesas largas y fuego encendido')" clase="foto-lateral" tamanos="50vw" class="h-100" />
    </div>

    <div class="col-md-8 col-lg-5 d-flex flex-column justify-content-center">
        <h1 class="titulo-grande mb-2">{{ __('Entrar') }}</h1>
        <p class="text-body-secondary mb-4">{{ __('Accede para reservar mesa y consultar o cancelar tus reservas.') }}</p>

        <form action="{{ route('login.post') }}" method="POST" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">{{ __('Correo electrónico') }}</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                       class="form-control form-control-lg @error('email') is-invalid @enderror" autofocus required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">{{ __('Contraseña') }}</label>
                <input type="password" id="password" name="password" autocomplete="current-password"
                       class="form-control form-control-lg @error('password') is-invalid @enderror" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="recordar" name="recordar" value="1">
                <label class="form-check-label" for="recordar">{{ __('Recordarme') }}</label>
            </div>

            <button type="submit" class="btn btn-cobre btn-lg w-100">{{ __('Entrar') }}</button>
        </form>

        <p class="mt-4 mb-0">
            {{ __('¿Aún no tienes cuenta?') }} <a href="{{ route('registro') }}" class="fw-semibold">{{ __('Crear una cuenta') }}</a>
        </p>
    </div>
</div>
@endsection
