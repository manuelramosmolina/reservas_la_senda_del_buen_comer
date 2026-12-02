@extends('layouts.app')

@section('title', 'Entrar · '.config('restaurante.nombre'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Iniciar sesión</h1>

                <form action="{{ route('login.post') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" autofocus required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="recordar" name="recordar" value="1">
                        <label class="form-check-label" for="recordar">Recordarme</label>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Entrar</button>
                </form>

                <p class="mt-3 mb-0 small text-center">
                    ¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
