{{-- Cabecera común: logo, menú según el tipo de usuario y botón de modo claro/oscuro --}}
<header class="cabecera senda-marco">
    <nav class="navbar navbar-expand-lg py-2" aria-label="Principal">
        <div class="container">
            <a class="navbar-brand marca d-flex align-items-center me-auto" href="{{ route('inicio') }}" aria-label="{{ config('restaurante.nombre') }}, inicio">
                <img src="{{ asset('img/logo.png') }}" alt="" class="logo-claro">
                <img src="{{ asset('img/logo-oscuro.png') }}" alt="" class="logo-oscuro">
                <span class="marca__texto">
                    <span class="marca__nombre">La Senda</span>
                    <span class="marca__lema">del buen comer</span>
                </span>
            </a>

            {{-- En el móvil: menú y modo a la derecha. En escritorio el modo queda el último de la fila --}}
            <div class="d-flex align-items-center order-lg-last ms-2">
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                        aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <x-boton-modo class="ms-1" />
            </div>

            <div class="collapse navbar-collapse justify-content-lg-end" id="menu">
                <ul class="navbar-nav align-items-lg-center gap-lg-3 py-3 py-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('inicio') }}#casa">La casa</a></li>
                    @auth
                        @if (auth()->user()->esAdmin())
                            <li class="nav-item"><a class="nav-link @if (request()->routeIs('admin.agenda', 'admin.reservas.*')) active @endif" href="{{ route('admin.agenda') }}">Reservas</a></li>
                            <li class="nav-item"><a class="nav-link @if (request()->routeIs('admin.mesas.*')) active @endif" href="{{ route('admin.mesas.index') }}">Mesas</a></li>
                            <li class="nav-item"><a class="nav-link @if (request()->routeIs('admin.dias.*')) active @endif" href="{{ route('admin.dias.index') }}">Días cerrados</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link @if (request()->routeIs('cliente.reservas.index')) active @endif" href="{{ route('cliente.reservas.index') }}">Mis reservas</a></li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('perfil.*')) active @endif" href="{{ route('perfil.show') }}"
                               title="Mi perfil">{{ auth()->user()->name }}</a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link">Salir</button>
                            </form>
                        </li>
                        @unless (auth()->user()->esAdmin())
                            <li class="nav-item mt-2 mt-lg-0"><a class="btn btn-cobre px-4" href="{{ route('cliente.reservas.create') }}">Reservar mesa</a></li>
                        @endunless
                    @else
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs('login')) active @endif" href="{{ route('login') }}">Entrar</a></li>
                        <li class="nav-item mt-2 mt-lg-0"><a class="btn btn-cobre px-4" href="{{ route('cliente.reservas.create') }}">Reservar mesa</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
</header>
