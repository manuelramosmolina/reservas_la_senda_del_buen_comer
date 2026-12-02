<x-mail::message>
# Tu reserva está confirmada

Hola, {{ $reserva->user->name }}:

¡Te esperamos! El restaurante ha **confirmado** tu reserva.

@include('emails.reservas._detalle')

Te guardamos la mesa {{ config('restaurante.minutos_cortesia') }} minutos. Si vas a llegar más tarde o no puedes venir, avísanos al {{ config('restaurante.telefono') }} o cancela desde «Mis reservas» hasta {{ config('restaurante.horas_minimas_cancelacion') }} horas antes.

<x-mail::button :url="route('cliente.reservas.index')" color="success">
Ver mis reservas
</x-mail::button>

Un saludo,<br>
{{ config('restaurante.nombre_completo') }}
</x-mail::message>
