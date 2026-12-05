{{-- Cabecera común: logo, menú según el tipo de usuario y, pegados al borde derecho,
     el selector de idioma y el botón de modo claro/oscuro --}}
<header class="cabecera senda-marco">
    <nav class="navbar navbar-expand-lg py-2" aria-label="{{ __('Principal') }}">
        <div class="container">
            <a class="navbar-brand marca d-flex align-items-center me-auto" href="{{ route('inicio') }}" aria-label="{{ config('restaurante.nombre') }}, {{ __('inicio') }}">
                <img src="{{ asset('img/logo.png') }}" alt="" class="logo-claro">
                <img src="{{ asset('img/logo-oscuro.png') }}" alt="" class="logo-oscuro">
                <span class="marca__texto">
                    <span class="marca__nombre">La Senda</span>
                    <span class="marca__lema">{{ __('del buen comer') }}</span>
                </span>
            </a>

            {{-- Siempre al final de la fila: idioma y modo (en el móvil, junto al botón del menú) --}}
            <div class="d-flex align-items-center order-lg-last ms-2">
                <div class="vr d-none d-lg-block mx-3 my-2"></div>
                <button class="navbar-toggler border-0 me-1" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                        aria-controls="menu" aria-expanded="false" aria-label="{{ __('Abrir menú') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <x-selector-idioma />
                <x-boton-modo class="ms-1" />
            </div>

            <div class="collapse navbar-collapse justify-content-lg-end" id="menu">
                <ul class="navbar-nav align-items-lg-center gap-2 gap-lg-3 py-3 py-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('inicio') }}#casa">{{ __('La casa') }}</a></li>
                    @auth
                        @if (auth()->user()->esAdmin())
                            <li class="nav-item"><a class="nav-link @if (request()->routeIs('admin.agenda', 'admin.reservas.*')) active @endif" href="{{ route('admin.agenda') }}">{{ __('Reservas') }}</a></li>
                            <li class="nav-item"><a class="nav-link @if (request()->routeIs('admin.mesas.*')) active @endif" href="{{ route('admin.mesas.index') }}">{{ __('Mesas') }}</a></li>
                            <li class="nav-item"><a class="nav-link @if (request()->routeIs('admin.dias.*')) active @endif" href="{{ route('admin.dias.index') }}">{{ __('Días cerrados') }}</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link @if (request()->routeIs('cliente.reservas.index')) active @endif" href="{{ route('cliente.reservas.index') }}">{{ __('Mis reservas') }}</a></li>
                        @endif

                        {{-- Usuario con sesión: inicial y nombre de pila en una píldora que lleva a Mi perfil --}}
                        <li class="nav-item">
                            <a class="usuario d-inline-flex align-items-center gap-2 rounded-pill fw-semibold text-decoration-none @if (request()->routeIs('perfil.*')) active @endif"
                               href="{{ route('perfil.show') }}" title="{{ __('Mi perfil') }}: {{ auth()->user()->name }}">
                                <span class="usuario__inicial rounded-circle d-inline-flex align-items-center justify-content-center" aria-hidden="true">{{ auth()->user()->inicial() }}</span>
                                <span class="usuario__nombre text-truncate">{{ auth()->user()->nombrePila() }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-cobre d-inline-flex align-items-center gap-1">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h3M16 17l5-5-5-5M21 12H9"/>
                                    </svg>
                                    {{ __('Salir') }}
                                </button>
                            </form>
                        </li>
                        @unless (auth()->user()->esAdmin())
                            <li class="nav-item mt-2 mt-lg-0"><a class="btn btn-cobre px-4" href="{{ route('cliente.reservas.create') }}">{{ __('Reservar mesa') }}</a></li>
                        @endunless
                    @else
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs('login')) active @endif" href="{{ route('login') }}">{{ __('Entrar') }}</a></li>
                        <li class="nav-item mt-2 mt-lg-0"><a class="btn btn-cobre px-4" href="{{ route('cliente.reservas.create') }}">{{ __('Reservar mesa') }}</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
</header>
