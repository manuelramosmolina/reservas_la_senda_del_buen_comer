<x-mail::message>
# No hemos podido aceptar tu reserva

Hola, {{ $reserva->user->name }}:

Lo sentimos: no podemos atender esta reserva.

@include('emails.reservas._detalle')

Puedes probar con otra fecha, turno o zona, o llamarnos al {{ config('restaurante.telefono') }} y buscamos una alternativa juntos.

<x-mail::button :url="route('cliente.reservas.create')" color="primary">
Hacer otra reserva
</x-mail::button>

Un saludo,<br>
{{ config('restaurante.nombre_completo') }}
</x-mail::message>
