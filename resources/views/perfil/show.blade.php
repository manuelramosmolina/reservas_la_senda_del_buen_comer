@extends('layouts.app')

@section('title', __('Mi perfil').' · '.config('restaurante.nombre'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="titulo-grande mb-4">{{ __('Mi perfil') }}</h1>

        {{-- ===== Datos personales ===== --}}
        <section class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">{{ __('Mis datos') }}</h2>
                <form action="{{ route('perfil.datos') }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">{{ __('Nombre') }}</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $usuario->name) }}"
                               class="form-control @error('name', 'datos') is-invalid @enderror" required>
                        @error('name', 'datos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label for="email" class="form-label">{{ __('Correo electrónico') }}</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $usuario->email) }}"
                                   class="form-control @error('email', 'datos') is-invalid @enderror" required>
                            @error('email', 'datos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-5 mb-3">
                            <label for="telefono" class="form-label">{{ __('Teléfono') }} <span class="text-muted">({{ __('opcional') }})</span></label>
                            <input type="tel" id="telefono" name="telefono" value="{{ old('telefono', $usuario->telefono) }}"
                                   class="form-control @error('telefono', 'datos') is-invalid @enderror">
                            @error('telefono', 'datos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cobre">{{ __('Guardar cambios') }}</button>
                </form>
            </div>
        </section>

        {{-- ===== Contraseña ===== --}}
        <section class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">{{ __('Cambiar contraseña') }}</h2>
                <form action="{{ route('perfil.password') }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="password_actual" class="form-label">{{ __('Contraseña actual') }}</label>
                        <input type="password" id="password_actual" name="password_actual" autocomplete="current-password"
                               class="form-control @error('password_actual', 'password') is-invalid @enderror" required>
                        @error('password_actual', 'password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">{{ __('Nueva contraseña') }}</label>
                            <input type="password" id="password" name="password" autocomplete="new-password" aria-describedby="ayuda-password"
                                   class="form-control @error('password', 'password') is-invalid @enderror" required>
                            @error('password', 'password')
                                <div class="invalid-feedback">@foreach ($errors->password->get('password') as $mensaje)<span class="d-block">{{ $mensaje }}</span>@endforeach</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">{{ __('Repite la nueva contraseña') }}</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   autocomplete="new-password" class="form-control" required>
                        </div>
                        <div class="col-12 mb-3">
                            <div id="ayuda-password" class="form-text">{{ __('Mínimo 8 caracteres, con mayúsculas, minúsculas, números y algún símbolo (por ejemplo ! @ # $).') }}</div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cobre">{{ __('Cambiar contraseña') }}</button>
                </form>
            </div>
        </section>

        {{-- ===== Mis datos personales (portabilidad) ===== --}}
        <section class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h2 class="h5 mb-2">{{ __('Descargar mis datos') }}</h2>
                <p class="small text-muted">{{ __('Descarga un archivo con tus datos de cuenta y el historial de tus reservas (formato JSON), según el derecho de portabilidad del RGPD.') }}</p>
                <a href="{{ route('perfil.exportar') }}" class="btn btn-outline-secondary">{{ __('Descargar mis datos') }}</a>
            </div>
        </section>

        {{-- ===== Zona de peligro ===== --}}
        <section class="card border-danger mb-4">
            <div class="card-body p-4">
                <h2 class="h5 text-danger mb-2">{{ __('Borrar mi cuenta') }}</h2>
                <p class="small">{{ __('Se borrarán tu cuenta y todas tus reservas, incluidas las próximas, y no se podrá deshacer. Las mesas que tenías reservadas quedarán libres para otros clientes.') }}</p>

                <form action="{{ route('perfil.borrar') }}" method="POST" novalidate
                      onsubmit="return confirm(@js(__('¿Seguro que quieres borrar tu cuenta y todas tus reservas? No se puede deshacer.')));">
                    @csrf
                    @method('DELETE')

                    <div class="mb-3">
                        <label for="password_confirmar" class="form-label">{{ __('Escribe tu contraseña para confirmar') }}</label>
                        <input type="password" id="password_confirmar" name="password_confirmar" autocomplete="current-password"
                               class="form-control @error('password_confirmar', 'borrar') is-invalid @enderror" required>
                        @error('password_confirmar', 'borrar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-danger">{{ __('Borrar mi cuenta') }}</button>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection
