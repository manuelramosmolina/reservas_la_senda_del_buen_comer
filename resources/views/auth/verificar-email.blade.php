@extends('layouts.app')

@section('title', __('Confirma tu correo').' · '.config('restaurante.nombre'))

@section('content')
<div class="row g-5 align-items-stretch justify-content-center">
    <div class="col-lg-6 d-none d-lg-block">
        <x-foto foto="sala" :alt="__('Sala del restaurante con mesas largas y fuego encendido')" clase="foto-lateral" tamanos="50vw" class="h-100" />
    </div>

    <div class="col-md-8 col-lg-5 d-flex flex-column justify-content-center">
        <p class="antetitulo mb-2">{{ __('Último paso') }}</p>
        <h1 class="titulo-grande mb-3">{{ __('Revisa tu correo') }}</h1>
        <p class="mb-2">
            {!! __('Te hemos enviado un enlace a :email. Púlsalo para confirmar tu cuenta y poder reservar mesa.', ['email' => '<strong class="text-break">'.e(auth()->user()->email).'</strong>']) !!}
        </p>
        <p class="text-body-secondary small mb-4">
            {{ __('El enlace caduca en :minutos minutos. Si no lo ves, mira también en la carpeta de spam.', ['minutos' => config('auth.verification.expire', 60)]) }}
        </p>

        <form action="{{ route('verification.send') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-cobre btn-lg w-100">{{ __('Reenviar el email') }}</button>
        </form>

        <p class="mt-4 mb-0 small">
            {{ __('¿El correo no es correcto?') }} <a href="{{ route('perfil.show') }}" class="fw-semibold">{{ __('Cámbialo en Mi perfil') }}</a>.
        </p>
    </div>
</div>
@endsection
