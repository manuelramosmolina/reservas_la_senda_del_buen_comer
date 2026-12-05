{{-- Selector de idioma de la cabecera: ES | EN (el activo, en negrita y subrayado) --}}
<nav class="idiomas d-flex align-items-center small {{ $attributes->get('class') }}" aria-label="{{ __('Idioma') }}">
    @foreach (config('restaurante.idiomas') as $codigo => $nombre)
        @if (! $loop->first)
            <span class="text-body-secondary" aria-hidden="true">|</span>
        @endif
        <a href="{{ route('idioma', $codigo) }}" lang="{{ $codigo }}" hreflang="{{ $codigo }}" title="{{ $nombre }}"
           @class(['activo' => app()->getLocale() === $codigo])
           @if (app()->getLocale() === $codigo) aria-current="true" @endif>{{ strtoupper($codigo) }}<span class="visually-hidden"> ({{ $nombre }})</span></a>
    @endforeach
</nav>
