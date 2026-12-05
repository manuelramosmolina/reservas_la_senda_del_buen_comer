@extends('layouts.app')

@section('title', __('Registro').' · '.config('restaurante.nombre'))

@section('content')
<div class="row g-5 align-items-stretch justify-content-center">
    <div class="col-lg-5 d-none d-lg-block">
        <x-foto foto="sala" :alt="__('Sala del restaurante con mesas largas y fuego encendido')" clase="foto-lateral" tamanos="40vw" class="h-100" />
    </div>
    <div class="col-md-10 col-lg-6">
        <div>
            <div>
                <h1 class="titulo-grande mb-2">{{ __('Crear cuenta') }}</h1>
                <p class="text-body-secondary mb-4">{{ __('Con tu cuenta puedes reservar mesa y gestionar tus reservas.') }}</p>

                <form action="{{ route('registro.post') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">{{ __('Nombre') }}</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('Correo electrónico') }}</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="telefono" class="form-label">{{ __('Teléfono') }} <span class="text-muted">({{ __('opcional') }})</span></label>
                        <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}"
                               class="form-control @error('telefono') is-invalid @enderror">
                        @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">{{ __('Contraseña') }}</label>
                            <input type="password" id="password" name="password" autocomplete="new-password" aria-describedby="ayuda-password"
                                   class="form-control @error('password') is-invalid @enderror" required>
                            {{-- Se muestran todos los requisitos que faltan, no solo el primero --}}
                            @error('password')
                                <div class="invalid-feedback">@foreach ($errors->get('password') as $mensaje)<span class="d-block">{{ $mensaje }}</span>@endforeach</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">{{ __('Repite la contraseña') }}</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   autocomplete="new-password" class="form-control" required>
                        </div>
                        <div class="col-12 mb-3">
                            <div id="ayuda-password" class="form-text">{{ __('Mínimo 8 caracteres, con mayúsculas, minúsculas, números y algún símbolo (por ejemplo ! @ # $).') }}</div>
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input @error('acepto_privacidad') is-invalid @enderror" type="checkbox"
                               id="acepto_privacidad" name="acepto_privacidad" value="1" @checked(old('acepto_privacidad')) required>
                        <label class="form-check-label small" for="acepto_privacidad">
                            {!! __('He leído y acepto la <a href=":url" target="_blank">política de privacidad</a>.', ['url' => route('legal.privacidad')]) !!}
                        </label>
                        @error('acepto_privacidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <p class="small text-muted">
                        {{ __('Responsable: :responsable. Finalidad: gestionar tu cuenta y tus reservas. Puedes acceder, rectificar o suprimir tus datos, como se explica en la política de privacidad.', ['responsable' => config('restaurante.nombre_completo')]) }}
                    </p>

                    <button type="submit" class="btn btn-cobre btn-lg w-100">{{ __('Registrarme') }}</button>
                </form>

                <p class="mt-4 mb-0">
                    {{ __('¿Ya tienes cuenta?') }} <a href="{{ route('login') }}">{{ __('Inicia sesión') }}</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
