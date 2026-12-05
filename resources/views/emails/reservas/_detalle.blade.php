<x-mail::table>
| {{ __('Tu reserva') }} | |
|:-----------|:--|
| {{ __('Día') }} | {{ ucfirst($reserva->fecha->copy()->locale(app()->getLocale())->isoFormat(__('dddd D [de] MMMM'))) }} |
| {{ __('Hora') }} | {{ $reserva->hora }} ({{ __($reserva->turno) }}) |
| {{ __('Comensales') }} | {{ $reserva->comensales }} |
| {{ __('Zona') }} | {{ ucfirst(__($reserva->zona)) }} |
</x-mail::table>
