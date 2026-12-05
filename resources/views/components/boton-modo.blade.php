{{-- Botón para cambiar entre modo claro y oscuro (lo gestiona public/js/senda.js) --}}
<button type="button" class="btn-modo {{ $attributes->get('class') }}" data-cambiar-modo data-texto-claro="{{ __('Cambiar a modo claro') }}" data-texto-oscuro="{{ __('Cambiar a modo oscuro') }}" aria-label="{{ __('Cambiar entre modo claro y oscuro') }}">
    <svg class="icono-sol" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
        <circle cx="12" cy="12" r="4.5"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M4.9 19.1l1.8-1.8M17.3 6.7l1.8-1.8"/>
    </svg>
    <svg class="icono-luna" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
        <path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/>
    </svg>
</button>
