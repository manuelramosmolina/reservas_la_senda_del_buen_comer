{{-- Tabla de reservas. En móvil se puede desplazar en horizontal. --}}
<div class="table-responsive">
    <table class="table table-hover align-middle bg-white border">
        <thead class="table-light">
            <tr>
                <th>Fecha</th>
                <th>Turno</th>
                <th>Hora</th>
                <th>Personas</th>
                <th>Zona</th>
                <th>Mesa(s)</th>
                <th>Estado</th>
                @if ($acciones) <th class="text-end">Acciones</th> @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($reservas as $reserva)
                <tr>
                    <td class="text-nowrap">{{ $reserva->fecha->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($reserva->turno) }}</td>
                    <td>{{ $reserva->hora }}</td>
                    <td>{{ $reserva->comensales }}</td>
                    <td>{{ ucfirst($reserva->zona) }}</td>
                    <td>{{ $reserva->mesas->pluck('nombre')->join(', ') ?: '—' }}</td>
                    <td>
                        <span class="badge text-bg-{{ $reserva->estado->color() }}">
                            {{ $reserva->estado->etiqueta() }}
                        </span>
                    </td>
                    @if ($acciones)
                        <td class="text-end">
                            @if ($reserva->esCancelable())
                                <form action="{{ route('cliente.reservas.cancelar', $reserva) }}" method="POST"
                                      onsubmit="return confirm('¿Seguro que quieres cancelar esta reserva?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Cancelar</button>
                                </form>
                            @endif
                        </td>
                    @endif
                </tr>
                @if ($reserva->notas)
                    <tr class="table-light">
                        <td colspan="{{ $acciones ? 8 : 7 }}" class="small text-muted">Notas: {{ $reserva->notas }}</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</div>
