<x-mail::message>
# {{ __('Tu reserva está confirmada') }}

{{ __('Hola, :nombre:', ['nombre' => $reserva->user->name]) }}

{!! __('¡Te esperamos! El restaurante ha **confirmado** tu reserva.') !!}

@include('emails.reservas._detalle')

{{ __('Te guardamos la mesa :minutos minutos. Si vas a llegar más tarde o no puedes venir, avísanos al :telefono o cancela desde «Mis reservas» hasta :horas horas antes.', ['minutos' => config('restaurante.minutos_cortesia'), 'telefono' => config('restaurante.telefono'), 'horas' => config('restaurante.horas_minimas_cancelacion')]) }}

<x-mail::button :url="route('cliente.reservas.index')" color="success">
{{ __('Ver mis reservas') }}
</x-mail::button>

{{ __('Un saludo,') }}<br>
{{ config('restaurante.nombre_completo') }}
</x-mail::message>
