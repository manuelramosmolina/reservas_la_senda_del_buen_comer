@extends('layouts.app')

@section('title', 'Reserva de '.$reserva->user->name.' · '.config('restaurante.nombre'))

@php
    $fechaTexto = ucfirst($reserva->fecha->copy()->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY'));
    $volver = route('admin.agenda', ['fecha' => $reserva->fecha->format('Y-m-d')]);
@endphp

@section('content')
    <a href="{{ $volver }}" class="btn btn-link px-0 mb-2">&lsaquo; Volver a la agenda del día</a>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h1 class="h4 mb-1">{{ $fechaTexto }}</h1>
                            <div class="text-muted">{{ ucfirst($reserva->turno) }} · {{ $reserva->hora }}</div>
                        </div>
                        <span class="badge fs-6 text-bg-{{ $reserva->estado->color() }}">{{ $reserva->estado->etiqueta() }}</span>
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-4">Comensales</dt>
                        <dd class="col-sm-8">{{ $reserva->comensales }}</dd>

                        <dt class="col-sm-4">Zona</dt>
                        <dd class="col-sm-8">{{ ucfirst($reserva->zona) }}</dd>

                        <dt class="col-sm-4">Mesa(s)</dt>
                        <dd class="col-sm-8">
                            @forelse ($reserva->mesas as $mesa)
                                <span class="badge text-bg-light border">{{ $mesa->nombre }} · {{ $mesa->capacidad }} pers.</span>
                            @empty
                                —
                            @endforelse
                        </dd>

                        <dt class="col-sm-4">Notas</dt>
                        <dd class="col-sm-8">{{ $reserva->notas ?: '—' }}</dd>

                        <dt class="col-sm-4">Reserva hecha el</dt>
                        <dd class="col-sm-8">{{ $reserva->created_at?->format('d/m/Y H:i') ?? '—' }}</dd>

                        @if ($reserva->updated_at && $reserva->created_at && $reserva->updated_at->ne($reserva->created_at))
                            <dt class="col-sm-4">Último cambio</dt>
                            <dd class="col-sm-8">{{ $reserva->updated_at->format('d/m/Y H:i') }}</dd>
                        @endif
                    </dl>

                    <hr>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @include('admin._acciones', ['reserva' => $reserva])
                        @unless ($reserva->estado->ocupaMesa())
                            <span class="text-muted small">Esta reserva ya está cerrada; no admite más cambios.</span>
                        @endunless
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Cliente</h2>
                    <div class="fw-semibold">{{ $reserva->user->name }}</div>
                    @if ($reserva->user->telefono)
                        <div><a href="tel:{{ $reserva->user->telefono }}">{{ $reserva->user->telefono }}</a></div>
                    @endif
                    <div class="text-break"><a href="mailto:{{ $reserva->user->email }}">{{ $reserva->user->email }}</a></div>

                    @if ($ausencias)
                        <div class="alert alert-warning small py-2 mt-3 mb-0">
                            No se presentó en {{ $ausencias }} reserva(s) anterior(es).
                        </div>
                    @endif

                    <h3 class="h6 mt-4">Otras reservas ({{ $totalOtras }})</h3>
                    @if ($otras->isEmpty())
                        <p class="small text-muted mb-0">Es su primera reserva.</p>
                    @else
                        <ul class="list-unstyled small mb-0">
                            @foreach ($otras as $o)
                                <li class="mb-1">
                                    <a href="{{ route('admin.reservas.show', $o) }}">{{ $o->fecha->format('d/m/Y') }} {{ $o->hora }}</a>
                                    · {{ $o->comensales }} pers.
                                    <span class="badge text-bg-{{ $o->estado->color() }}">{{ $o->estado->etiqueta() }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
