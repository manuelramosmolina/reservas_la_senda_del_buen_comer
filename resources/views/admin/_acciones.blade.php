{{-- Botones según el estado: pendiente → confirmar / rechazar; confirmada → cancelar --}}
@php
    $acciones = match ($reserva->estado) {
        \App\Enums\EstadoReserva::Pendiente => [
            ['confirmada', 'Confirmar', 'btn-success', null],
            ['rechazada', 'Rechazar', 'btn-outline-danger', '¿Rechazar esta reserva?'],
        ],
        \App\Enums\EstadoReserva::Confirmada => [
            ['cancelada', 'Cancelar', 'btn-outline-secondary', '¿Cancelar esta reserva confirmada?'],
        ],
        default => [], // rechazada y cancelada son estados finales
    };
@endphp

<div class="d-inline-flex gap-1">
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
