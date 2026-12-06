@extends('layouts.app')

@section('title', __('Nueva reserva').' · '.config('restaurante.nombre'))
@section('ancho', 'completo')

@section('content')
{{-- Banda con foto --}}
<section class="cabecera-foto">
    <picture>
        <source media="(max-width: 800px)" srcset="{{ asset('img/portada-800.jpg') }}">
        <img src="{{ asset('img/portada.jpg') }}" alt="" class="portada__imagen" style="object-position: center 60%">
    </picture>
    <div class="portada__velo"></div>
    <div class="container position-relative pb-4">
        <p class="antetitulo mb-2">{{ __('Tu mesa junto a la brasa') }}</p>
        <h1 class="titulo-grande mb-0">{{ __('Reservar mesa') }}</h1>
    </div>
</section>

<div class="container py-5">
    <div class="row g-5">
        {{-- ===== Formulario ===== --}}
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <p class="text-body-secondary mb-4">
                        {{ __('Abrimos de martes a domingo. Puedes reservar con hasta :dias días de antelación.', ['dias' => config('restaurante.dias_antelacion')]) }}
                    </p>

                    <form action="{{ route('cliente.reservas.store') }}" method="POST" id="form-reserva" novalidate>
                        @csrf

                        <div class="row g-4">
                            <div class="col-sm-7">
                                <label for="fecha" class="form-label fw-semibold">{{ __('Fecha') }}</label>
                                <input type="date" id="fecha" name="fecha" value="{{ old('fecha', $fechaSugerida) }}"
                                       min="{{ $fechaMin }}" max="{{ $fechaMax }}" aria-describedby="ayuda-fecha"
                                       class="form-control form-control-lg @error('fecha') is-invalid @enderror" required>
                                @error('fecha') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div id="ayuda-fecha" class="form-text">
                                    {{ __('Pulsa para elegir el día.') }}
                                    <span id="dia-semana" class="fw-semibold"></span>
                                </div>
                                <div id="aviso-fecha" class="form-text text-danger d-none"></div>
                            </div>

                            <div class="col-sm-5">
                                <label for="comensales" class="form-label fw-semibold">{{ __('Personas') }}</label>
                                <input type="number" id="comensales" name="comensales"
                                       value="{{ old('comensales', 2) }}" min="1" max="{{ $maxComensales }}"
                                       class="form-control form-control-lg @error('comensales') is-invalid @enderror" required>
                                @error('comensales') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <fieldset class="col-12">
                                <legend class="form-label fw-semibold fs-6">{{ __('Turno') }}</legend>
                                <div class="d-flex gap-2">
                                    @foreach (['comida' => __('Comida'), 'cena' => __('Cena')] as $valor => $texto)
                                        <input type="radio" class="btn-check" name="turno" id="turno-{{ $valor }}" value="{{ $valor }}"
                                               autocomplete="off" @checked(old('turno', 'comida') === $valor)>
                                        <label class="btn btn-outline-cobre flex-fill py-2" for="turno-{{ $valor }}">{{ $texto }}</label>
                                    @endforeach
                                </div>
                                @error('turno') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </fieldset>

                            <fieldset class="col-12">
                                <legend class="form-label fw-semibold fs-6">{{ __('Hora') }}</legend>
                                <div id="horas" class="d-flex flex-wrap gap-2" data-old="{{ old('hora') }}"></div>
                                <p id="horas-vacio" class="form-text mb-0">{{ __('Elige primero la fecha.') }}</p>
                                @error('hora') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </fieldset>

                            <fieldset class="col-12">
                                <legend class="form-label fw-semibold fs-6">{{ __('Zona') }}</legend>
                                <div class="d-flex gap-2">
                                    @foreach ($zonas as $zona)
                                        <input type="radio" class="btn-check" name="zona" id="zona-{{ $zona }}" value="{{ $zona }}"
                                               autocomplete="off" @checked(old('zona', 'interior') === $zona)>
                                        <label class="btn btn-outline-cobre flex-fill py-2" for="zona-{{ $zona }}">{{ ucfirst(__($zona)) }}</label>
                                    @endforeach
                                </div>
                                @error('zona') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </fieldset>

                            <div class="col-12">
                                <label for="notas" class="form-label fw-semibold">{{ __('Notas') }} <span class="text-body-secondary fw-normal">({{ __('opcional') }})</span></label>
                                <textarea id="notas" name="notas" rows="3" maxlength="500"
                                          placeholder="{{ __('Alergias, trona para bebé, celebración...') }}}}"
                                          class="form-control @error('notas') is-invalid @enderror">{{ old('notas') }}</textarea>
                                @error('notas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text">
                                    {{ __('Si nos indicas alergias o intolerancias, solo las usaremos para preparar tu servicio.') }}
                                    <a href="{{ route('legal.privacidad') }}" target="_blank">{{ __('Más información') }}</a>.
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                            <button type="submit" id="btn-reservar" class="btn btn-cobre btn-lg flex-grow-1">{{ __('Enviar reserva') }}</button>
                            <a href="{{ route('cliente.reservas.index') }}" class="btn btn-outline-secondary btn-lg">{{ __('Volver') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ===== Cómo funciona y condiciones ===== --}}
        <aside class="col-lg-5">
            <h2 class="titulo-grande mb-4">{{ __('Así de fácil') }}</h2>
            <div class="d-grid gap-4 mb-5">
                <div class="paso">
                    <p class="paso__numero">1</p>
                    <h3 class="h5 fw-semibold mb-1">{{ __('Elige día y turno') }}</h3>
                    <p class="text-body-secondary mb-0">{{ __('Comida o cena, la hora que prefieras y cuántos sois.') }}</p>
                </div>
                <div class="paso">
                    <p class="paso__numero">2</p>
                    <h3 class="h5 fw-semibold mb-1">{{ __('Te asignamos mesa') }}</h3>
                    <p class="text-body-secondary mb-0">{{ __('Si ese turno está lleno, te proponemos otra zona u otro turno.') }}</p>
                </div>
                <div class="paso">
                    <p class="paso__numero">3</p>
                    <h3 class="h5 fw-semibold mb-1">{{ __('Te confirmamos por correo') }}</h3>
                    <p class="text-body-secondary mb-0">{{ __('Tu reserva queda pendiente hasta que el restaurante la confirma.') }}</p>
                </div>
            </div>

            <div class="border rounded p-4 bg-body-tertiary small">
                <h3 class="h6 fw-semibold mb-2">{{ __('Antes de reservar, ten en cuenta') }}</h3>
                <ul class="mb-0 ps-3">
                    <li>{{ __('Los niños y bebés también cuentan como comensales. Si necesitas trona, indícalo en las notas.') }}</li>
                    <li>{{ __('Guardamos la mesa :minutos minutos. Si vas a llegar más tarde, llámanos.', ['minutos' => config('restaurante.minutos_cortesia')]) }}</li>
                    <li>{{ __('Puedes cancelar desde «Mis reservas» hasta :horas horas antes. Después, avísanos por teléfono.', ['horas' => config('restaurante.horas_minimas_cancelacion')]) }}</li>
                    <li>{{ __('Para grupos de más de :max personas o celebraciones, llámanos al', ['max' => $maxComensales]) }}
                        <a href="tel:+34{{ str_replace(' ', '', config('restaurante.telefono')) }}">{{ config('restaurante.telefono') }}</a>.</li>
                    <li>{!! __('Tu reserva queda <strong>pendiente</strong> hasta que el restaurante la confirme.') !!}</li>
                </ul>
            </div>
        </aside>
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
    const HOY          = @json($fechaMin);       // fecha del servidor (no la del ordenador del cliente)
    const MINIMA_HOY   = @json($horaMinimaHoy);  // hoy solo se ofrecen horas desde aquí ('24:00' = ninguna)
    const IDIOMA       = @json(app()->getLocale() === 'en' ? 'en-GB' : 'es-ES');
    // Textos en el idioma de la página (con Js::from: la directiva json de Blade corta el array por las comas)
    const TEXTOS       = {{ Js::from([
        'elige' => __('Elige primero la fecha.'),
        'cerrado' => __('Ese día el restaurante está cerrado.'),
        'bloqueado' => __('Ese día el restaurante permanece cerrado.'),
        'sinTurno' => __('Ese turno no está disponible ese día.'),
        'sinHorasTurno' => __('Hoy ya no quedan horas para este turno. Prueba con otro turno u otro día.'),
        'sinHorasHoy' => __('Para hoy ya no quedan horas disponibles, elige otro día.'),
    ]) }};

    const fecha  = document.getElementById('fecha');
    const horas  = document.getElementById('horas');
    const vacio  = document.getElementById('horas-vacio');
    const aviso  = document.getElementById('aviso-fecha');
    const boton  = document.getElementById('btn-reservar');
    const turnos = document.querySelectorAll('input[name="turno"]');

    const turnoElegido = () => (document.querySelector('input[name="turno"]:checked') || {}).value;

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

    function mostrarHoras(lista, mensaje) {
        const anterior = (document.querySelector('input[name="hora"]:checked') || {}).value || horas.dataset.old;
        horas.innerHTML = '';
        lista.forEach(function (h) {
            const id = 'hora-' + h.replace(':', '');
            const radio = document.createElement('input');
            radio.type = 'radio'; radio.className = 'btn-check'; radio.name = 'hora';
            radio.id = id; radio.value = h; radio.autocomplete = 'off'; radio.checked = h === anterior;
            const etiqueta = document.createElement('label');
            etiqueta.className = 'btn btn-outline-cobre'; etiqueta.htmlFor = id; etiqueta.textContent = h;
            horas.append(radio, etiqueta);
        });
        vacio.textContent = mensaje || '';
        vacio.classList.toggle('d-none', !mensaje);
    }

    // Muestra la fecha elegida en texto: "Martes, 1 de diciembre"
    const diaSemana = document.getElementById('dia-semana');
    function mostrarFechaEnTexto() {
        if (!fecha.value) { diaSemana.textContent = ''; return; }
        const [a, m, d] = fecha.value.split('-').map(Number);
        const texto = new Date(a, m - 1, d).toLocaleDateString(IDIOMA, { weekday: 'long', day: 'numeric', month: 'long' });
        diaSemana.textContent = texto.charAt(0).toUpperCase() + texto.slice(1);
    }

    function actualizarHoras() {
        mostrarFechaEnTexto();

        if (!fecha.value) {
            mostrarHoras([], TEXTOS.elige);
            mostrarAviso('');
            return;
        }
        if (diasCerrados.includes(diaIso(fecha.value))) {
            mostrarHoras([], '');
            mostrarAviso(TEXTOS.cerrado);
            return;
        }
        if (bloqueados.includes(fecha.value)) {
            mostrarHoras([], '');
            mostrarAviso(TEXTOS.bloqueado);
            return;
        }

        const turnoDia = (horarios[diaIso(fecha.value)] || {})[turnoElegido()];
        if (!turnoDia) {
            mostrarHoras([], '');
            mostrarAviso(TEXTOS.sinTurno);
            return;
        }

        let lista = franjas(turnoDia[0], turnoDia[1]);
        if (fecha.value === HOY) {
            // Hoy: fuera las horas que ya pasaron o están a menos del margen mínimo
            lista = lista.filter(h => h >= MINIMA_HOY);
            if (lista.length === 0) {
                const turnosDeHoy = Object.values(horarios[diaIso(fecha.value)] || {});
                const quedaAlguno = turnosDeHoy.some(t => t[1] >= MINIMA_HOY);
                mostrarHoras([], '');
                mostrarAviso(quedaAlguno ? TEXTOS.sinHorasTurno : TEXTOS.sinHorasHoy);
                return;
            }
        }

        mostrarAviso('');
        mostrarHoras(lista, '');
    }

    fecha.addEventListener('change', actualizarHoras);
    turnos.forEach(t => t.addEventListener('change', actualizarHoras));
    actualizarHoras();
})();
</script>
@endpush
