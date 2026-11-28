<x-mail::table>
| Tu reserva | |
|:-----------|:--|
| Día | {{ ucfirst($reserva->fecha->copy()->locale('es')->isoFormat('dddd D [de] MMMM')) }} |
| Hora | {{ $reserva->hora }} ({{ $reserva->turno }}) |
| Comensales | {{ $reserva->comensales }} |
| Zona | {{ ucfirst($reserva->zona) }} |
</x-mail::table>
