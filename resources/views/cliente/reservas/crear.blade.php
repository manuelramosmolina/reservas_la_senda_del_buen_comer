@extends('layouts.app')

@section('title', 'Nueva reserva · '.config('restaurante.nombre'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">Reservar mesa</h1>
                <p class="text-muted small mb-3">
                    Abrimos de martes a domingo. Puedes reservar con hasta
                    {{ config('restaurante.dias_antelacion') }} días de antelación.
                </p>

                {{-- Políticas de reserva --}}
                <details class="border rounded bg-light px-3 py-2 mb-4 small">
                    <summary class="fw-semibold">Antes de reservar, ten en cuenta</summary>
                    <ul class="mb-1 mt-2 ps-3">
                        <li>Los niños y bebés también cuentan como comensales. Si necesitas trona, indícalo en las notas.</li>
                        <li>Guardamos la mesa {{ config('restaurante.minutos_cortesia') }} minutos. Si vas a llegar más tarde, llámanos.</li>
                        <li>Puedes cancelar desde "Mis reservas" hasta {{ config('restaurante.horas_minimas_cancelacion') }} horas antes.
                            Después, avísanos por teléfono.</li>
                        <li>Para grupos de más de {{ $maxComensales }} personas o celebraciones, llámanos al
                            <a href="tel:+34{{ str_replace(' ', '', config('restaurante.telefono')) }}">{{ config('restaurante.telefono') }}</a>.</li>
                        <li>Tu reserva queda <strong>pendiente</strong> hasta que el restaurante la confirme.</li>
                    </ul>
                </details>

                <form action="{{ route('cliente.reservas.store') }}" method="POST" id="form-reserva" novalidate>
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="fecha" class="form-label">Fecha</label>
                            <input type="date" id="fecha" name="fecha" value="{{ old('fecha', $fechaSugerida) }}"
                                   min="{{ $fechaMin }}" max="{{ $fechaMax }}" aria-describedby="ayuda-fecha"
                                   class="form-control @error('fecha') is-invalid @enderror" required>
                            @error('fecha') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div id="ayuda-fecha" class="form-text">
                                Pulsa para elegir el día.
                                <span id="dia-semana" class="fw-semibold"></span>
                            </div>
                            <div id="aviso-fecha" class="form-text text-danger d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="comensales" class="form-label">Comensales</label>
                            <input type="number" id="comensales" name="comensales"
                                   value="{{ old('comensales', 2) }}" min="1" max="{{ $maxComensales }}"
                                   class="form-control @error('comensales') is-invalid @enderror" required>
                            @error('comensales') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="turno" class="form-label">Turno</label>
                            <select id="turno" name="turno"
                                    class="form-select @error('turno') is-invalid @enderror" required>
                                <option value="comida" @selected(old('turno') === 'comida')>Comida</option>
                                <option value="cena" @selected(old('turno') === 'cena')>Cena</option>
                            </select>
                            @error('turno') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="hora" class="form-label">Hora</label>
                            <select id="hora" name="hora" data-old="{{ old('hora') }}"
                                    class="form-select @error('hora') is-invalid @enderror" required>
                                <option value="">Elige primero la fecha</option>
                            </select>
                            @error('hora') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <span class="form-label d-block">Zona</span>
                            @foreach ($zonas as $zona)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input @error('zona') is-invalid @enderror" type="radio"
                                           name="zona" id="zona-{{ $zona }}" value="{{ $zona }}"
                                           @checked(old('zona', 'interior') === $zona)>
                                    <label class="form-check-label" for="zona-{{ $zona }}">{{ ucfirst($zona) }}</label>
                                </div>
                            @endforeach
                            @error('zona') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="notas" class="form-label">Notas <span class="text-muted">(opcional)</span></label>
                            <textarea id="notas" name="notas" rows="3" maxlength="500"
                                      placeholder="Alergias, trona para bebé, celebración..."
                                      class="form-control @error('notas') is-invalid @enderror">{{ old('notas') }}</textarea>
                            @error('notas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">
                                Si nos indicas alergias o intolerancias, solo las usaremos para preparar tu servicio.
                                <a href="{{ route('legal.privacidad') }}" target="_blank">Más información</a>.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                        <button type="submit" id="btn-reservar" class="btn btn-warning flex-grow-1">Enviar reserva</button>
                        <a href="{{ route('cliente.reservas.index') }}" class="btn btn-outline-secondary">Volver</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Ayuda en el navegador: solo ofrece turnos y horas válidos para el día elegido.
// La validación de verdad la hace el servidor (ReservaService).
(function () {
    const horarios     = @json($horarios);       // {2: {comida: ['13:00','16:00'], cena: [...]}, ...}
    const diasCerrados = @json($diasCerrados);   // [1] = lunes
    const bloqueados   = @json($bloqueados);     // ['2026-12-24', ...]
    const INTERVALO    = 30;                     // minutos entre horas ofrecidas

    const fecha = document.getElementById('fecha');
    const turno = document.getElementById('turno');
    const hora  = document.getElementById('hora');
    const aviso = document.getElementById('aviso-fecha');
    const boton = document.getElementById('btn-reservar');

    // Día ISO (1 = lunes ... 7 = domingo) sin problemas de zona horaria
    function diaIso(valor) {
        const [a, m, d] = valor.split('-').map(Number);
        const dia = new Date(a, m - 1, d).getDay();
        return dia === 0 ? 7 : dia;
    }

    function franjas(inicio, fin) {
        const aMin = t => { const [h, m] = t.split(':').map(Number); return h * 60 + m; };
        const aTxt = n => String(Math.floor(n / 60)).padStart(2, '0') + ':' + String(n % 60).padStart(2, '0');
        const lista = [];
        for (let n = aMin(inicio); n <= aMin(fin); n += INTERVALO) lista.push(aTxt(n));
        return lista;
    }

    function mostrarAviso(texto) {
        aviso.textContent = texto;
        aviso.classList.toggle('d-none', !texto);
        boton.disabled = !!texto;
    }

    // Muestra la fecha elegida en texto: "Martes, 1 de diciembre"
    const diaSemana = document.getElementById('dia-semana');
    function mostrarFechaEnTexto() {
        if (!fecha.value) { diaSemana.textContent = ''; return; }
        const [a, m, d] = fecha.value.split('-').map(Number);
        const texto = new Date(a, m - 1, d).toLocaleDateString('es-ES', { weekday: 'long', day: 'numeric', month: 'long' });
        diaSemana.textContent = texto.charAt(0).toUpperCase() + texto.slice(1);
    }

    function actualizarHoras() {
        mostrarFechaEnTexto();
        const anterior = hora.value || hora.dataset.old;
        hora.innerHTML = '';

        if (!fecha.value) {
            hora.add(new Option('Elige primero la fecha', ''));
            mostrarAviso('');
            return;
        }
        if (diasCerrados.includes(diaIso(fecha.value))) {
            hora.add(new Option('—', ''));
            mostrarAviso('Ese día el restaurante está cerrado.');
            return;
        }
        if (bloqueados.includes(fecha.value)) {
            hora.add(new Option('—', ''));
            mostrarAviso('Ese día el restaurante permanece cerrado.');
            return;
        }

        const turnoDia = (horarios[diaIso(fecha.value)] || {})[turno.value];
        if (!turnoDia) {
            hora.add(new Option('—', ''));
            mostrarAviso('Ese turno no está disponible ese día.');
            return;
        }

        mostrarAviso('');
        franjas(turnoDia[0], turnoDia[1]).forEach(h => hora.add(new Option(h, h, false, h === anterior)));
    }

    fecha.addEventListener('change', actualizarHoras);
    turno.addEventListener('change', actualizarHoras);
    actualizarHoras();
})();
</script>
@endpush
