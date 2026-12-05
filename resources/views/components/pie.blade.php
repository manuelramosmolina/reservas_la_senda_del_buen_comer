{{-- Pie común: marca, contacto, horario (sale de config/restaurante.php), enlaces, redes y textos legales --}}
@php
    $nombresDias = [1 => __('Lunes'), __('Martes'), __('Miércoles'), __('Jueves'), __('Viernes'), __('Sábado'), __('Domingo')];

    // Agrupa los días seguidos que tienen el mismo horario: "Martes a jueves", "Viernes a domingo"...
    $grupos = [];
    foreach (config('restaurante.horarios') as $dia => $turnos) {
        $ultimo = count($grupos) - 1;
        if ($ultimo >= 0 && $grupos[$ultimo]['turnos'] === $turnos && $grupos[$ultimo]['hasta'] === $dia - 1) {
            $grupos[$ultimo]['hasta'] = $dia;
        } else {
            $grupos[] = ['desde' => $dia, 'hasta' => $dia, 'turnos' => $turnos];
        }
    }
    $cerrados = collect(config('restaurante.dias_cerrados'))->map(fn ($d) => $nombresDias[$d])->join(', ', ' '.__('y').' ');
    $telefono = '+34'.str_replace(' ', '', config('restaurante.telefono'));
@endphp

<footer class="pie senda-marco mt-auto">
    <div class="container pt-5 pb-4">
        <div class="row g-4 pb-4">
            <div class="col-md-6 col-lg-3">
                <a class="marca marca--pie d-inline-flex align-items-center text-decoration-none mb-3" href="{{ route('inicio') }}" aria-label="{{ config('restaurante.nombre') }}, {{ __('inicio') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="" class="logo-claro">
                    <img src="{{ asset('img/logo-oscuro.png') }}" alt="" class="logo-oscuro">
                    <span class="marca__texto">
                        <span class="marca__nombre">La Senda</span>
                        <span class="marca__lema">{{ __('del buen comer') }}</span>
                    </span>
                </a>
                <p class="text-body-secondary small mb-3">{{ __('Carnes a la brasa y cocina de mercado en Alomartes (Granada).') }}</p>
                <div class="d-flex gap-2">
                    <a href="https://www.instagram.com/" class="red-social" target="_blank" rel="noopener" aria-label="Instagram ({{ __('se abre en otra pestaña') }})">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".6"/></svg>
                    </a>
                    <a href="https://www.facebook.com/" class="red-social" target="_blank" rel="noopener" aria-label="Facebook ({{ __('se abre en otra pestaña') }})">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M14.5 21v-7.5H17l.5-3h-3V8.6c0-.9.4-1.6 1.7-1.6h1.4V4.3c-.5-.1-1.4-.2-2.3-.2-2.4 0-3.8 1.4-3.8 3.9v2.5H9v3h2.5V21"/></svg>
                    </a>
                    <a href="https://www.tiktok.com/" class="red-social" target="_blank" rel="noopener" aria-label="TikTok ({{ __('se abre en otra pestaña') }})">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M14 3.5v11.2a3.8 3.8 0 1 1-3.8-3.8"/><path d="M14 3.5c.4 2.6 2.2 4.3 4.8 4.5"/></svg>
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <h2 class="antetitulo font-sans mb-3">{{ __('Contacto') }}</h2>
                <address class="small mb-2">{{ config('restaurante.direccion') }}</address>
                <p class="small mb-2"><a href="tel:{{ $telefono }}" class="link-body-emphasis link-underline-opacity-0">{{ config('restaurante.telefono') }}</a></p>
                <p class="small mb-0"><a href="mailto:{{ config('restaurante.email') }}">{{ config('restaurante.email') }}</a></p>
            </div>

            <div class="col-md-6 col-lg-3">
                <h2 class="antetitulo font-sans mb-3">{{ __('Horario') }}</h2>
                @foreach ($grupos as $grupo)
                    <p class="small mb-2">
                        @if ($grupo['hasta'] !== $grupo['desde']){{ __(':desde a :hasta', ['desde' => $nombresDias[$grupo['desde']], 'hasta' => app()->getLocale() === 'es' ? mb_strtolower($nombresDias[$grupo['hasta']]) : $nombresDias[$grupo['hasta']]]) }}@else{{ $nombresDias[$grupo['desde']] }}@endif<br>
                        {{ collect($grupo['turnos'])->map(fn ($h) => $h[0].'–'.$h[1])->join(' · ') }}
                    </p>
                @endforeach
                @if ($cerrados)
                    <p class="small text-body-secondary mb-0">{{ __(':dias cerrado', ['dias' => $cerrados]) }}</p>
                @endif
            </div>

            <nav class="col-md-6 col-lg-3" aria-label="{{ __('Pie de página') }}">
                <h2 class="antetitulo font-sans mb-3">{{ __('La web') }}</h2>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2"><a href="{{ route('inicio') }}" class="link-body-emphasis link-underline-opacity-0">{{ __('Inicio') }}</a></li>
                    @if (auth()->user()?->esAdmin())
                        <li class="mb-2"><a href="{{ route('admin.agenda') }}" class="link-body-emphasis link-underline-opacity-0">{{ __('Panel de reservas') }}</a></li>
                    @else
                        <li class="mb-2"><a href="{{ route('cliente.reservas.create') }}" class="link-body-emphasis link-underline-opacity-0">{{ __('Reservar mesa') }}</a></li>
                        <li class="mb-2"><a href="{{ route('cliente.reservas.index') }}" class="link-body-emphasis link-underline-opacity-0">{{ __('Mis reservas') }}</a></li>
                    @endif
                    @guest
                        <li><a href="{{ route('login') }}" class="link-body-emphasis link-underline-opacity-0">{{ __('Entrar') }}</a></li>
                    @else
                        <li><a href="{{ route('perfil.show') }}" class="link-body-emphasis link-underline-opacity-0">{{ __('Mi perfil') }}</a></li>
                    @endguest
                </ul>
            </nav>
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-2 pt-3 border-top small text-body-secondary" style="border-color: var(--senda-marco-borde) !important">
            <span>© {{ date('Y') }} {{ config('restaurante.nombre') }} · {{ __('Proyecto de fin de grado DAW, datos de ejemplo') }}</span>
            <nav class="d-flex flex-wrap gap-3" aria-label="{{ __('Información legal') }}">
                <a href="{{ route('legal.aviso') }}" class="link-secondary">{{ __('Aviso legal') }}</a>
                <a href="{{ route('legal.privacidad') }}" class="link-secondary">{{ __('Privacidad') }}</a>
                <a href="{{ route('legal.cookies') }}" class="link-secondary">Cookies</a>
            </nav>
        </div>
    </div>
</footer>
