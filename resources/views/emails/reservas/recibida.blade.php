<x-mail::message>
# {{ __('Hemos recibido tu reserva') }}

{{ __('Hola, :nombre:', ['nombre' => $reserva->user->name]) }}

{!! __('Gracias por reservar en el :restaurante. Tu reserva está **pendiente de confirmar**: te escribiremos en cuanto el restaurante la revise.', ['restaurante' => e(config('restaurante.nombre_completo'))]) !!}

@include('emails.reservas._detalle')

<x-mail::button :url="route('cliente.reservas.index')" color="primary">
{{ __('Ver mis reservas') }}
</x-mail::button>

{{ __('Puedes cancelarla desde «Mis reservas» hasta :horas horas antes. Para cualquier cambio, llámanos al :telefono.', ['horas' => config('restaurante.horas_minimas_cancelacion'), 'telefono' => config('restaurante.telefono')]) }}

{{ __('Un saludo,') }}<br>
{{ config('restaurante.nombre_completo') }}
</x-mail::message>
