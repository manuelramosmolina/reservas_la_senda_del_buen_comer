{{-- Reservas del cliente: tarjetas en móvil, tabla en tablet/escritorio --}}

{{-- Móvil --}}
<div class="d-md-none">
    @foreach ($reservas as $reserva)
        <div class="card mb-2">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <div class="fw-semibold">{{ $reserva->fecha->format('d/m/Y') }} · {{ $reserva->hora }}</div>
                    <span class="badge text-bg-{{ $reserva->estado->color() }}">{{ $reserva->estado->etiqueta() }}</span>
                </div>
                <div class="small">
                    {{ ucfirst($reserva->turno) }} · {{ $reserva->comensales }} pers. · {{ ucfirst($reserva->zona) }} ·
                    Mesa(s): {{ $reserva->mesas->pluck('nombre')->join(', ') ?: '—' }}
                </div>
                @if ($reserva->notas)
                    <div class="small text-muted mt-1">Notas: {{ $reserva->notas }}</div>
                @endif
                @if ($acciones && $reserva->esCancelable())
                    @include('cliente.reservas._cancelar', ['reserva' => $reserva, 'clase' => 'mt-2'])
                @endif
            </div>
        </div>
    @endforeach
</div>

{{-- Tablet y escritorio --}}
<div class="table-responsive d-none d-md-block">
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
                    <td>
                        {{ $reserva->mesas->pluck('nombre')->join(', ') ?: '—' }}
                        @if ($reserva->notas)
                            <div class="small text-muted">Notas: {{ $reserva->notas }}</div>
                        @endif
                    </td>
                    <td>
                        <span class="badge text-bg-{{ $reserva->estado->color() }}">
                            {{ $reserva->estado->etiqueta() }}
                        </span>
                    </td>
                    @if ($acciones)
                        <td class="text-end">
                            @if ($reserva->esCancelable())
                                @include('cliente.reservas._cancelar', ['reserva' => $reserva, 'clase' => ''])
                            @endif
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
