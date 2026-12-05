{{-- Botón para que el cliente cancele su reserva --}}
<form action="{{ route('cliente.reservas.cancelar', $reserva) }}" method="POST" class="{{ $clase ?? '' }}"
      onsubmit="return confirm(@js(__('¿Seguro que quieres cancelar esta reserva?')));">
    @csrf
    @method('PATCH')
    <button type="submit" class="btn btn-outline-danger btn-sm">{{ __('Cancelar') }}</button>
</form>
