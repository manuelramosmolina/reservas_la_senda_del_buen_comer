{{-- Bloque común de las páginas de error. Recibe: $codigo, $titulo, $mensaje y, opcional, $recargar --}}
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 text-center py-5">
        <p class="display-1 fw-bold text-cobre mb-0">{{ $codigo }}</p>
        <h1 class="titulo-grande mb-3">{{ $titulo }}</h1>
        <p class="text-muted mb-4">{{ $mensaje }}</p>

        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
            @if (! empty($recargar))
                <a href="{{ url()->previous() }}" class="btn btn-cobre px-4">{{ __('Volver a intentarlo') }}</a>
            @endif
            @auth
                <a href="{{ route('panel') }}" class="btn {{ empty($recargar) ? 'btn-cobre' : 'btn-outline-secondary' }} px-4">{{ __('Ir a mi zona') }}</a>
            @endauth
            <a href="{{ route('inicio') }}" class="btn btn-outline-secondary px-4">{{ __('Volver a la portada') }}</a>
        </div>
    </div>
</div>
