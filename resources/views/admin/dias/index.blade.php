@extends('layouts.app')

@section('title', 'Días cerrados · '.config('restaurante.nombre'))

@php
    $nombresDia = ['', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo'];
@endphp

@section('content')
    <h1 class="h3 mb-3">Días cerrados</h1>
    <p class="text-muted small">
        Cierre semanal fijo: lunes. Aquí puedes cerrar días sueltos o periodos (vacaciones, festivos,
        eventos privados). Si ya hay reservas esos días no se cancelan solas: te avisaremos para que las revises.
    </p>

    <div class="row g-4">
        {{-- Formulario --}}
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Cerrar días</h2>
                    <form action="{{ route('admin.dias.store') }}" method="POST" novalidate>
                        @csrf
                        <div class="row g-2">
                            <div class="col-6">
                                <label for="desde" class="form-label">Desde</label>
                                <input type="date" id="desde" name="desde" min="{{ $hoy }}"
                                       value="{{ old('desde', $hoy) }}"
                                       class="form-control @error('desde') is-invalid @enderror" required>
                                @error('desde') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-6">
                                <label for="hasta" class="form-label">Hasta <span class="text-muted">(opcional)</span></label>
                                <input type="date" id="hasta" name="hasta" min="{{ $hoy }}" value="{{ old('hasta') }}"
                                       class="form-control @error('hasta') is-invalid @enderror">
                                @error('hasta') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label for="motivo" class="form-label">Motivo <span class="text-muted">(opcional)</span></label>
                                <input type="text" id="motivo" name="motivo" maxlength="100" value="{{ old('motivo') }}"
                                       placeholder="Vacaciones, boda privada..."
                                       class="form-control @error('motivo') is-invalid @enderror">
                                @error('motivo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <button type="submit" class="btn btn-cobre w-100 mt-3">Cerrar</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Listado --}}
        <div class="col-lg-7">
            <h2 class="h5 mb-3">Próximos días cerrados</h2>
            @if ($proximos->isEmpty())
                <div class="alert alert-light border">No hay días cerrados próximamente.</div>
            @else
                <div class="list-group">
                    @foreach ($proximos as $dia)
                        @php $reservas = $reservasPorDia[$dia->fecha->format('Y-m-d')] ?? 0; @endphp
                        <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <span class="fw-semibold">
                                    {{ ucfirst($nombresDia[$dia->fecha->dayOfWeekIso]) }} {{ $dia->fecha->format('d/m/Y') }}
                                </span>
                                @if ($dia->motivo)
                                    <span class="text-muted">· {{ $dia->motivo }}</span>
                                @endif
                                @if ($reservas)
                                    <div class="small text-danger">
                                        {{ $reservas }} reserva(s) activa(s) —
                                        <a href="{{ route('admin.agenda', ['fecha' => $dia->fecha->format('Y-m-d')]) }}">revisar</a>
                                    </div>
                                @endif
                            </div>
                            <form action="{{ route('admin.dias.destroy', $dia) }}" method="POST"
                                  onsubmit="return confirm('¿Volver a abrir el {{ $dia->fecha->format('d/m/Y') }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-success btn-sm">Abrir</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
