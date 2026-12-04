@extends('layouts.app')

@section('title', 'Reservas · '.config('restaurante.nombre'))

@php
    // Enlace al panel conservando los filtros actuales; $cambios sobrescribe valores
    $enlace = function (array $cambios = []) use ($fecha, $filtroTurno, $filtroEstado) {
        $parametros = array_merge([
            'fecha' => $fecha->format('Y-m-d'),
            'turno' => $filtroTurno,
            'estado' => $filtroEstado?->value,
        ], $cambios);

        return route('admin.agenda', array_filter($parametros));
    };

    $titulo = ucfirst($fecha->copy()->locale('es')->isoFormat('dddd D [de] MMMM'));
    $anterior = $enlace(['fecha' => $fecha->copy()->subDay()->format('Y-m-d')]);
    $siguiente = $enlace(['fecha' => $fecha->copy()->addDay()->format('Y-m-d')]);
@endphp

@push('styles')
<style>
    .tira-dias { scrollbar-width: thin; }
    /* Los días se estiran para ocupar todo el ancho; si no caben (móvil), la tira se desliza */
    .tira-dias .dia { flex: 1 0 4.5rem; line-height: 1.15; }
    .tira-dias .dia.cerrado { opacity: .5; }
    .flecha-dia { align-self: stretch; display: flex; align-items: center; font-size: 1.5rem; padding: 0 .6rem; }
    .reserva-fila { cursor: pointer; }
    /* Aunque se abra, la lista de pendientes no empuja la agenda: tiene su propio scroll */
    .lista-pendientes { max-height: 45vh; overflow-y: auto; }
    .reserva-fila:hover { background: var(--bs-tertiary-bg); }
</style>
@endpush

@section('content')

    {{-- ===== Pendientes de confirmar (plegable) ===== --}}
    @if ($pendientes->isNotEmpty())
        @php $proxima = $pendientes->first(); @endphp
        <div class="alert alert-warning py-2 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <strong>{{ $pendientes->count() }} reserva(s) pendiente(s) de confirmar</strong>
                    <span class="small text-body-secondary">
                        · la más próxima: {{ $proxima->fecha->format('d/m') }} a las {{ $proxima->hora }}
                    </span>
                </div>
                <button class="btn btn-sm btn-outline-secondary" type="button" id="boton-pendientes" data-bs-toggle="collapse"
                        data-bs-target="#lista-pendientes" aria-expanded="false" aria-controls="lista-pendientes">
                    Ver lista
                </button>
            </div>
            {{-- Plegada por defecto: así la tira de días queda arriba. Se recuerda si el usuario la abre. --}}
            <div class="collapse mt-2" id="lista-pendientes">
                <h2 class="visually-hidden">Pendientes de confirmar</h2>
                <div class="list-group lista-pendientes">
                    @foreach ($pendientes as $p)
                        <div class="list-group-item reserva-fila d-flex flex-wrap justify-content-between align-items-center gap-2"
                             data-href="{{ route('admin.reservas.show', $p) }}">
                            <div>
                                <a href="{{ route('admin.reservas.show', $p) }}" class="fw-semibold text-decoration-none">
                                    {{ $p->fecha->format('d/m') }} · {{ $p->hora }} · {{ $p->user->name }}
                                </a>
                                <div class="small text-muted">
                                    {{ ucfirst($p->turno) }} · {{ $p->comensales }} pers. · {{ ucfirst($p->zona) }}
                                </div>
                            </div>
                            @include('admin._acciones', ['reserva' => $p])
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        <p class="text-muted small mb-3">Pendientes de confirmar: ninguna. ¡Todo al día!</p>
    @endif

    {{-- ===== Tira de días, con flechas a los lados (← → también con el teclado) ===== --}}
    <div class="d-flex align-items-center gap-2 mb-3">
    <a href="{{ $anterior }}" id="dia-anterior" data-conservar-posicion class="btn btn-outline-secondary flecha-dia flex-shrink-0"
       title="Día anterior (←)" aria-label="Día anterior">&lsaquo;</a>
    <nav class="tira-dias d-flex gap-2 overflow-auto pt-2 pb-2 px-2 flex-grow-1" aria-label="Elegir día">
        @foreach ($tira as $d)
            <a href="{{ $enlace(['fecha' => $d['fecha']]) }}" data-conservar-posicion
               @if ($d['seleccionado']) aria-current="date" id="dia-seleccionado" @endif
               class="dia btn btn-sm text-center position-relative
                      {{ $d['seleccionado'] ? 'btn-cobre' : 'btn-outline-secondary' }} {{ $d['cerrado'] ? 'cerrado' : '' }}">
                <div class="small">{{ $d['diaSemana'] }}{{ $d['esHoy'] ? ' · hoy' : '' }}</div>
                <div class="fs-5 fw-bold">{{ $d['numero'] }}</div>
                <div class="small">
                    @if ($d['cerrado'])
                        cerrado
                    @else
                        {{ $d['reservas'] }} res.
                    @endif
                </div>
                @if ($d['pendientes'])
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-warning">
                        {{ $d['pendientes'] }}<span class="visually-hidden"> pendientes</span>
                    </span>
                @endif
            </a>
        @endforeach
    </nav>
    <a href="{{ $siguiente }}" id="dia-siguiente" data-conservar-posicion class="btn btn-outline-secondary flecha-dia flex-shrink-0"
       title="Día siguiente (→)" aria-label="Día siguiente">&rsaquo;</a>
    </div>

    {{-- ===== Cabecera del día (solo informativa) ===== --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">{{ $titulo }}</h1>
        <form method="GET" action="{{ route('admin.agenda') }}" class="d-flex gap-2" id="form-saltar">
            @if ($filtroTurno) <input type="hidden" name="turno" value="{{ $filtroTurno }}"> @endif
            @if ($filtroEstado) <input type="hidden" name="estado" value="{{ $filtroEstado->value }}"> @endif
            <label for="saltar-fecha" class="visually-hidden">Ir a una fecha</label>
            <input type="date" id="saltar-fecha" name="fecha" value="{{ $fecha->format('Y-m-d') }}"
                   class="form-control form-control-sm">
            @unless ($fecha->isToday())
                <a href="{{ $enlace(['fecha' => today()->format('Y-m-d')]) }}" data-conservar-posicion class="btn btn-outline-secondary btn-sm">Hoy</a>
            @endunless
        </form>
    </div>

    {{-- ===== Ocupación ===== --}}
    @if ($motivoCierre)
        <div class="alert alert-secondary">{{ $motivoCierre }}</div>
    @else
        <div class="row g-2 mb-3">
            @foreach ($ocupacion as $nombre => $o)
                @php $pct = $o['porcentaje']; @endphp
                <div class="col-md-6">
                    <div class="border rounded bg-body-tertiary p-2 px-3 h-100">
                        <div class="d-flex justify-content-between small">
                            <strong>{{ ucfirst($nombre) }} <span class="fw-normal text-muted">{{ $o['horario'] }}</span></strong>
                            <strong>{{ $pct }}%</strong>
                        </div>
                        <div class="small text-muted mb-1">
                            {{ $o['reservas'] }} reservas · {{ $o['comensales'] }} comensales ·
                            {{ $o['mesasOcupadas'] }}/{{ $o['totalMesas'] }} mesas
                        </div>
                        <div class="progress" style="height: .4rem" role="progressbar" aria-label="Ocupación {{ $nombre }}"
                             aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar {{ $pct >= 85 ? 'bg-danger' : ($pct >= 60 ? 'bg-warning' : 'bg-success') }}"
                                 style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- ===== Filtros de un clic ===== --}}
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a data-conservar-posicion class="nav-link py-1 {{ $filtroTurno ? '' : 'active' }}" href="{{ $enlace(['turno' => null]) }}">
                    Todos <span class="badge text-bg-light">{{ $totalDia }}</span>
                </a>
            </li>
            @foreach (['comida' => 'Comida', 'cena' => 'Cena'] as $valor => $texto)
                <li class="nav-item">
                    <a data-conservar-posicion class="nav-link py-1 {{ $filtroTurno === $valor ? 'active' : '' }}" href="{{ $enlace(['turno' => $valor]) }}">
                        {{ $texto }} <span class="badge text-bg-light">{{ $contadorTurno[$valor] ?? 0 }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="d-flex flex-wrap gap-1 ms-md-auto">
            @foreach (\App\Enums\EstadoReserva::cases() as $caso)
                @php $activo = $filtroEstado === $caso; @endphp
                <a href="{{ $enlace(['estado' => $activo ? null : $caso->value]) }}" data-conservar-posicion
                   class="btn btn-sm {{ $activo ? 'btn-'.$caso->color() : 'btn-outline-'.$caso->color() }}"
                   @if ($activo) aria-pressed="true" @endif>
                    {{ $caso->etiqueta() }} {{ $contadorEstado[$caso->value] ?? 0 }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- ===== Agenda del día, agrupada por turno y hora ===== --}}
    @if ($totalFiltradas === 0)
        <div class="alert alert-light border">
            No hay reservas para este día{{ $filtroTurno || $filtroEstado ? ' con esos filtros' : '' }}.
        </div>
    @else
        @foreach ($agenda as $turno => $porHora)
            <h2 class="h6 text-uppercase text-muted mt-4 mb-2">{{ $turno }}</h2>

            @foreach ($porHora as $hora => $reservas)
                <div class="mb-3">
                    <div class="small fw-semibold mb-1">
                        {{ $hora }}
                        <span class="text-muted fw-normal">· {{ $reservas->count() }} reserva(s) · {{ $reservas->sum('comensales') }} pers.</span>
                    </div>
                    <div class="list-group">
                        @foreach ($reservas as $r)
                            <div class="list-group-item reserva-fila d-flex flex-wrap justify-content-between align-items-center gap-2"
                                 data-href="{{ route('admin.reservas.show', $r) }}">
                                <div class="me-auto">
                                    <a href="{{ route('admin.reservas.show', $r) }}" class="fw-semibold text-decoration-none">
                                        {{ $r->user->name }}
                                    </a>
                                    <span class="badge text-bg-{{ $r->estado->color() }} ms-1">{{ $r->estado->etiqueta() }}</span>
                                    <div class="small text-muted">
                                        {{ $r->comensales }} pers. · {{ ucfirst($r->zona) }} ·
                                        Mesa(s): {{ $r->mesas->pluck('nombre')->join(', ') ?: '—' }}
                                        @if ($r->user->telefono)
                                            · <a href="tel:{{ $r->user->telefono }}">{{ $r->user->telefono }}</a>
                                        @endif
                                    </div>
                                    @if ($r->notas)
                                        <div class="small fst-italic">“{{ $r->notas }}”</div>
                                    @endif
                                </div>
                                @include('admin._acciones', ['reserva' => $r])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endforeach
    @endif
@endsection

@push('scripts')
<script>
(function () {
    // ---- Conservar la posición de la pantalla al cambiar de día, filtrar o confirmar/rechazar ----
    // La página se recarga, pero vuelve al mismo sitio en vez de saltar arriba.
    const CLAVE_POSICION = 'agenda-posicion';
    function guardarPosicion() {
        try {
            sessionStorage.setItem(CLAVE_POSICION, JSON.stringify({ y: window.scrollY, t: Date.now() }));
        } catch (e) { /* sin almacenamiento: simplemente no se recuerda */ }
    }
    document.querySelectorAll('[data-conservar-posicion]').forEach(function (enlace) {
        enlace.addEventListener('click', guardarPosicion);
    });
    document.querySelectorAll('main form').forEach(function (form) {
        form.addEventListener('submit', guardarPosicion);
    });

    // ---- Pendientes: plegadas por defecto; si el usuario las abre, se recuerda ----
    const listaPendientes = document.getElementById('lista-pendientes');
    const botonPendientes = document.getElementById('boton-pendientes');
    if (listaPendientes && botonPendientes) {
        let abierta = false;
        try { abierta = localStorage.getItem('agenda-pendientes-abierta') === '1'; } catch (e) {}
        if (abierta) {
            listaPendientes.classList.add('show'); // sin animación, antes de recolocar la pantalla
            botonPendientes.setAttribute('aria-expanded', 'true');
            botonPendientes.textContent = 'Ocultar lista';
        }
        listaPendientes.addEventListener('show.bs.collapse', function () {
            botonPendientes.textContent = 'Ocultar lista';
            try { localStorage.setItem('agenda-pendientes-abierta', '1'); } catch (e) {}
        });
        listaPendientes.addEventListener('hide.bs.collapse', function () {
            botonPendientes.textContent = 'Ver lista';
            try { localStorage.removeItem('agenda-pendientes-abierta'); } catch (e) {}
        });
    }

    try {
        const guardada = JSON.parse(sessionStorage.getItem(CLAVE_POSICION) || 'null');
        sessionStorage.removeItem(CLAVE_POSICION);
        if (guardada && Date.now() - guardada.t < 15000) {
            window.scrollTo(0, guardada.y);
        }
    } catch (e) {}

    // Pulsar en cualquier parte de una reserva abre su ficha (salvo en botones y enlaces)
    document.querySelectorAll('[data-href]').forEach(function (fila) {
        fila.addEventListener('click', function (e) {
            if (e.target.closest('a, button, form, input')) return;
            window.location = fila.dataset.href;
        });
    });

    // Elegir una fecha en el calendario navega directamente, sin botón "Filtrar"
    const saltar = document.getElementById('saltar-fecha');
    saltar.addEventListener('change', function () {
        if (saltar.value) document.getElementById('form-saltar').submit();
    });

    // Atajos de teclado: ← día anterior, → día siguiente
    document.addEventListener('keydown', function (e) {
        if (e.target.closest('input, textarea, select') || e.altKey || e.ctrlKey || e.metaKey) return;
        if (e.key === 'ArrowLeft') document.getElementById('dia-anterior').click();
        if (e.key === 'ArrowRight') document.getElementById('dia-siguiente').click();
    });

    // Que el día elegido quede centrado en la tira (en móvil se desplaza).
    // Solo se mueve la tira en horizontal; scrollIntoView movía también la página entera.
    const elegido = document.getElementById('dia-seleccionado');
    if (elegido) {
        const tira = elegido.closest('.tira-dias');
        const caja = tira.getBoundingClientRect();
        const dia = elegido.getBoundingClientRect();
        tira.scrollLeft += (dia.left + dia.width / 2) - (caja.left + caja.width / 2);
    }
})();
</script>
@endpush
