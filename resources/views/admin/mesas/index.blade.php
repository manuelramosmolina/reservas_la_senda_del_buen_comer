@extends('layouts.app')

@section('title', 'Mesas · '.config('restaurante.nombre'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Mesas</h1>
        <a href="{{ route('admin.mesas.create') }}" class="btn btn-cobre">Nueva mesa</a>
    </div>

    <p class="text-muted small">
        Las mesas no se borran porque guardan el historial de reservas. Si una mesa deja de usarse,
        desactívala: no se asignará a reservas nuevas.
    </p>

    @forelse ($mesasPorZona as $zona => $mesas)
        @php
            $activas = $mesas->where('activa', true);
        @endphp
        <section class="mb-4">
            <h2 class="h5">
                {{ ucfirst($zona) }}
                <span class="text-muted small fw-normal">
                    · {{ $activas->count() }} mesas activas · {{ $activas->sum('capacidad') }} plazas
                </span>
            </h2>

            <div class="list-group">
                @foreach ($mesas as $mesa)
                    <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2
                                {{ $mesa->activa ? '' : 'bg-body-tertiary text-body-secondary' }}">
                        <div>
                            <span class="fw-semibold">{{ $mesa->nombre }}</span>
                            <span class="ms-1">· {{ $mesa->capacidad }} pers.</span>
                            @unless ($mesa->activa)
                                <span class="badge text-bg-secondary ms-1">Inactiva</span>
                            @endunless
                            @if ($mesa->reservas_futuras_activas_count)
                                <div class="small">{{ $mesa->reservas_futuras_activas_count }} reserva(s) próximas</div>
                            @endif
                        </div>

                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.mesas.edit', $mesa) }}" class="btn btn-outline-secondary btn-sm">Editar</a>
                            <form action="{{ route('admin.mesas.activa', $mesa) }}" method="POST"
                                  @if ($mesa->activa) onsubmit="return confirm('¿Desactivar la mesa {{ $mesa->nombre }}?');" @endif>
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $mesa->activa ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                    {{ $mesa->activa ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @empty
        <div class="alert alert-light border">Todavía no hay mesas. Crea la primera.</div>
    @endforelse
@endsection
