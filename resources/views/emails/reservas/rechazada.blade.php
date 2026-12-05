<x-mail::message>
# {{ __('No hemos podido aceptar tu reserva') }}

{{ __('Hola, :nombre:', ['nombre' => $reserva->user->name]) }}

{{ __('Lo sentimos: no podemos atender esta reserva.') }}

@include('emails.reservas._detalle')

{{ __('Puedes probar con otra fecha, turno o zona, o llamarnos al :telefono y buscamos una alternativa juntos.', ['telefono' => config('restaurante.telefono')]) }}

<x-mail::button :url="route('cliente.reservas.create')" color="primary">
{{ __('Hacer otra reserva') }}
</x-mail::button>

{{ __('Un saludo,') }}<br>
{{ config('restaurante.nombre_completo') }}
</x-mail::message>
