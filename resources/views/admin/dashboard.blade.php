@extends('layouts.app')

@section('title', 'Panel admin · Camino de la Huerta')

@php
    $dias = ['', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo'];
    $textoFecha = $dias[$fecha->dayOfWeekIso].' '.$fecha->format('d/m/Y');
    $filtros = array_filter(['turno' => $filtroTurno, 'estado' => $filtroEstado?->value]);
@endphp

@section('content')
    <h1 class="h3 mb-4">Panel de administración</h1>

    {{-- ===== Pendientes de revisar ===== --}}
    <section class="mb-5">
        <h2 class="h5">
            Pendientes de confirmar
            <span class="badge text-bg-warning">{{ $pendientes->count() }}</span>
        </h2>

        @if ($pendientes->isEmpty())
            <p class="text-muted">No hay reservas pendientes. ¡Todo al día!</p>
        @else
            <div class="list-group">
                @foreach ($pendientes as $p)
                    <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <a href="{{ route('admin.dashboard', ['fecha' => $p->fecha->format('Y-m-d')]) }}"
                               class="fw-semibold text-decoration-none">
                                {{ $p->fecha->format('d/m/Y') }} · {{ $p->hora }}
                            </a>
                            <span class="text-muted">· {{ ucfirst($p->turno) }} · {{ ucfirst($p->zona) }}</span>
                            <div class="small">{{ $p->user->name }} · {{ $p->comensales }} pers.</div>
                        </div>
                        @include('admin._acciones', ['reserva' => $p])
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ===== Reservas del día ===== --}}
    <section>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 mb-0">Reservas del {{ $textoFecha }}</h2>

            <div class="btn-group" role="group" aria-label="Cambiar de día">
                <a class="btn btn-outline-dark btn-sm"
                   href="{{ route('admin.dashboard', ['fecha' => $fecha->copy()->subDay()->format('Y-m-d')] + $filtros) }}">&laquo; Anterior</a>
                <a class="btn btn-outline-dark btn-sm"
                   href="{{ route('admin.dashboard', $filtros) }}">Hoy</a>
                <a class="btn btn-outline-dark btn-sm"
                   href="{{ route('admin.dashboard', ['fecha' => $fecha->copy()->addDay()->format('Y-m-d')] + $filtros) }}">Siguiente &raquo;</a>
            </div>
        </div>

        {{-- Filtros --}}
        <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-2 align-items-end mb-3">
            <div class="col-6 col-md-3">
                <label for="fecha" class="form-label small mb-1">Fecha</label>
                <input type="date" id="fecha" name="fecha" value="{{ $fecha->format('Y-m-d') }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3">
                <label for="turno" class="form-label small mb-1">Turno</label>
                <select id="turno" name="turno" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="comida" @selected($filtroTurno === 'comida')>Comida</option>
                    <option value="cena" @selected($filtroTurno === 'cena')>Cena</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="estado" class="form-label small mb-1">Estado</label>
                <select id="estado" name="estado" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    @foreach (\App\Enums\EstadoReserva::cases() as $caso)
                        <option value="{{ $caso->value }}" @selected($filtroEstado === $caso)>{{ $caso->etiqueta() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm flex-grow-1">Filtrar</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
            </div>
        </form>

        {{-- Ocupación por turno --}}
        @if ($motivoCierre)
            <div class="alert alert-secondary">{{ $motivoCierre }}</div>
        @else
            <div class="row g-3 mb-3">
                @foreach ($ocupacion as $nombre => $o)
                    @php $pct = $o['totalMesas'] ? round($o['mesasOcupadas'] * 100 / $o['totalMesas']) : 0; @endphp
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h3 class="h6 mb-1">{{ ucfirst($nombre) }}</h3>
                                    <span class="small text-muted">{{ $o['horario'] }}</span>
                                </div>
                                <div class="d-flex justify-content-between small mb-2">
                                    <span>
                                        {{ $o['reservas'] }} reservas · {{ $o['comensales'] }} comensales ·
                                        {{ $o['mesasOcupadas'] }}/{{ $o['totalMesas'] }} mesas
                                    </span>
                                    <strong class="ms-2">{{ $pct }}%</strong>
                                </div>
                                <div class="progress" style="height: .5rem" role="progressbar" aria-label="Ocupación {{ $nombre }}"
                                     aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar {{ $pct >= 85 ? 'bg-danger' : ($pct >= 60 ? 'bg-warning' : 'bg-success') }}"
                                         style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Tabla del día --}}
        @if ($reservasDia->isEmpty())
            <div class="alert alert-light border">No hay reservas para este día{{ $filtros ? ' con esos filtros' : '' }}.</div>
        @else
            {{-- Móvil: una tarjeta por reserva --}}
            <div class="d-md-none">
                @foreach ($reservasDia as $r)
                    <div class="card mb-2">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <div class="fw-semibold">{{ $r->hora }} · {{ ucfirst($r->turno) }}</div>
                                <span class="badge text-bg-{{ $r->estado->color() }}">{{ $r->estado->etiqueta() }}</span>
                            </div>
                            <div>{{ $r->user->name }}</div>
                            <div class="small text-muted text-break">
                                @if ($r->user->telefono)
                                    <a href="tel:{{ $r->user->telefono }}">{{ $r->user->telefono }}</a> ·
                                @endif
                                {{ $r->user->email }}
                            </div>
                            <div class="small mt-1">
                                {{ $r->comensales }} pers. · {{ ucfirst($r->zona) }} ·
                                Mesa(s): {{ $r->mesas->pluck('nombre')->join(', ') ?: '—' }}
                            </div>
                            @if ($r->notas)
                                <div class="small fst-italic mt-1">“{{ $r->notas }}”</div>
                            @endif
                            <div class="mt-2">@include('admin._acciones', ['reserva' => $r])</div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Tablet y escritorio: tabla --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle bg-white border">
                    <thead class="table-light">
                        <tr>
                            <th>Turno</th>
                            <th>Hora</th>
                            <th>Cliente</th>
                            <th>Pers.</th>
                            <th>Zona</th>
                            <th>Mesa(s)</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reservasDia as $r)
                            <tr>
                                <td>{{ ucfirst($r->turno) }}</td>
                                <td>{{ $r->hora }}</td>
                                <td>
                                    {{ $r->user->name }}
                                    <div class="small text-muted">
                                        @if ($r->user->telefono)
                                            <a href="tel:{{ $r->user->telefono }}">{{ $r->user->telefono }}</a> ·
                                        @endif
                                        {{ $r->user->email }}
                                    </div>
                                    @if ($r->notas)
                                        <div class="small fst-italic">“{{ $r->notas }}”</div>
                                    @endif
                                </td>
                                <td>{{ $r->comensales }}</td>
                                <td>{{ ucfirst($r->zona) }}</td>
                                <td>{{ $r->mesas->pluck('nombre')->join(', ') ?: '—' }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $r->estado->color() }}">{{ $r->estado->etiqueta() }}</span>
                                </td>
                                <td class="text-end">@include('admin._acciones', ['reserva' => $r])</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
