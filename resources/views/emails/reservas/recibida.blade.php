<x-mail::message>
# Hemos recibido tu reserva

Hola, {{ $reserva->user->name }}:

Gracias por reservar en el Restaurante Camino de la Huerta. Tu reserva está **pendiente de confirmar**: te escribiremos en cuanto el restaurante la revise.

@include('emails.reservas._detalle')

<x-mail::button :url="route('cliente.reservas.index')" color="primary">
Ver mis reservas
</x-mail::button>

Puedes cancelarla desde «Mis reservas» hasta {{ config('restaurante.horas_minimas_cancelacion') }} horas antes. Para cualquier cambio, llámanos al {{ config('restaurante.telefono') }}.

Un saludo,<br>
Restaurante Camino de la Huerta
</x-mail::message>
