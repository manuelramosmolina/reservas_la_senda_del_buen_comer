@extends('layouts.app')

@section('title', 'Registro · '.config('restaurante.nombre'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Crear cuenta</h1>

                <form action="{{ route('registro.post') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono <span class="text-muted">(opcional)</span></label>
                        <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}"
                               class="form-control @error('telefono') is-invalid @enderror">
                        @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Repite la contraseña</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control" required>
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input @error('acepto_privacidad') is-invalid @enderror" type="checkbox"
                               id="acepto_privacidad" name="acepto_privacidad" value="1" @checked(old('acepto_privacidad')) required>
                        <label class="form-check-label small" for="acepto_privacidad">
                            He leído y acepto la <a href="{{ route('legal.privacidad') }}" target="_blank">política de privacidad</a>.
                        </label>
                        @error('acepto_privacidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <p class="small text-muted">
                        Responsable: {{ config('restaurante.nombre_completo') }}. Finalidad: gestionar tu cuenta y tus reservas.
                        Puedes acceder, rectificar o suprimir tus datos, como se explica en la política de privacidad.
                    </p>

                    <button type="submit" class="btn btn-warning w-100">Registrarme</button>
                </form>

                <p class="mt-3 mb-0 small text-center">
                    ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
