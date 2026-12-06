{{-- Botones según el estado:
     pendiente  → confirmar / rechazar
     confirmada → cancelar (y "no presentado" cuando ya pasó la hora)
     ya pasó la hora (aunque sea hoy) → solo "no presentado" --}}
@php
    $haPasado = $reserva->yaPaso();
    $acciones = $haPasado ? [] : match ($reserva->estado) {
        \App\Enums\EstadoReserva::Pendiente => [
            ['confirmada', 'Confirmar', 'btn-success', null],
            ['rechazada', 'Rechazar', 'btn-outline-danger', '¿Rechazar esta reserva?'],
        ],
        \App\Enums\EstadoReserva::Confirmada => array_filter([
            $reserva->puedeMarcarseNoPresentado()
                ? ['ausente', 'No presentado', 'btn-outline-secondary', '¿Marcar que el cliente no se presentó?']
                : null,
            ['cancelada', 'Cancelar', 'btn-outline-secondary', '¿Cancelar esta reserva confirmada?'],
        ]),
        default => [], // rechazada, cancelada y no presentado son estados finales
    };
    if ($haPasado && $reserva->puedeMarcarseNoPresentado()) {
        $acciones = [['ausente', 'No presentado', 'btn-outline-secondary', '¿Marcar que el cliente no se presentó?']];
    }
@endphp

@if ($haPasado && $reserva->estado === \App\Enums\EstadoReserva::Pendiente)
    <span class="small text-body-secondary">Quedó sin confirmar</span>
@endif

<div class="d-inline-flex flex-wrap gap-1">
    @foreach ($acciones as [$valor, $texto, $clase, $confirmacion])
        <form action="{{ route('admin.reservas.estado', $reserva) }}" method="POST"
              @if ($confirmacion) onsubmit="return confirm('{{ $confirmacion }}');" @endif>
            @csrf
            @method('PATCH')
            <input type="hidden" name="estado" value="{{ $valor }}">
            <button type="submit" class="btn btn-sm {{ $clase }}">{{ $texto }}</button>
        </form>
    @endforeach
</div>
