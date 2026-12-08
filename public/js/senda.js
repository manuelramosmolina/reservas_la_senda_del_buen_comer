// La Senda del Buen Comer · comportamiento común a todas las páginas
(function () {
    // ---- Modo claro / oscuro ----
    // El modo inicial lo pone un script en el <head> (antes de pintar, para que no parpadee).
    // Aquí solo se cambia al pulsar el botón y se recuerda en el navegador (no es una cookie).
    const html = document.documentElement;

    function actualizarBotones() {
        const oscuro = html.getAttribute('data-bs-theme') === 'dark';
        document.querySelectorAll('[data-cambiar-modo]').forEach(function (boton) {
            // Los textos vienen de la vista (data-texto-*), así salen en el idioma de la página
            const texto = oscuro ? boton.dataset.textoClaro : boton.dataset.textoOscuro;
            boton.setAttribute('aria-label', texto);
            boton.setAttribute('title', texto);
        });
    }

    document.querySelectorAll('[data-cambiar-modo]').forEach(function (boton) {
        boton.addEventListener('click', function () {
            const nuevo = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-bs-theme', nuevo);
            try { localStorage.setItem('senda-modo', nuevo === 'dark' ? 'oscuro' : 'claro'); } catch (e) { /* sin almacenamiento */ }
            actualizarBotones();
        });
    });
    actualizarBotones();

    // ---- Avisos flotantes ----
    // Se muestran al cargar la página; los de éxito desaparecen solos a los 5 segundos.
    if (window.bootstrap) {
        document.querySelectorAll('.aviso-flotante .toast').forEach(function (aviso) {
            bootstrap.Toast.getOrCreateInstance(aviso).show();
        });
    }

    // ---- Ver u ocultar la contraseña ----
    // A cada campo de contraseña se le añade un botón con un ojo. Oculta por defecto.
    // Si este código no carga, el campo funciona igual que siempre.
    const OJO = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
    const OJO_TACHADO = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.6 5.1A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a17.6 17.6 0 0 1-2.9 3.9M6.6 6.6C3.7 8.4 2 12 2 12s3.6 7 10 7a10.4 10.4 0 0 0 5.4-1.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/><path d="M3 3l18 18"/></svg>';
    const textoMostrar = document.body.dataset.textoMostrarClave || 'Mostrar contraseña';
    const textoOcultar = document.body.dataset.textoOcultarClave || 'Ocultar contraseña';

    document.querySelectorAll('input[type="password"]').forEach(function (campo) {
        const caja = document.createElement('div');
        caja.className = 'campo-clave';
        // Bootstrap muestra el mensaje de error si lo anterior tiene «is-invalid»: se copia a la caja
        if (campo.classList.contains('is-invalid')) caja.classList.add('is-invalid');
        campo.parentNode.insertBefore(caja, campo);
        caja.appendChild(campo);

        const boton = document.createElement('button');
        boton.type = 'button';
        boton.className = 'campo-clave__boton';
        caja.appendChild(boton);

        function pintar(visible) {
            boton.innerHTML = visible ? OJO_TACHADO : OJO;
            boton.setAttribute('aria-label', visible ? textoOcultar : textoMostrar);
            boton.setAttribute('title', visible ? textoOcultar : textoMostrar);
            boton.setAttribute('aria-pressed', visible ? 'true' : 'false');
        }
        pintar(false);

        boton.addEventListener('click', function () {
            const visible = campo.type === 'password';
            campo.type = visible ? 'text' : 'password';
            pintar(visible);
            campo.focus();
        });
        // Al enviar el formulario se vuelve a ocultar (que el navegador no la guarde como texto)
        if (campo.form) campo.form.addEventListener('submit', function () { campo.type = 'password'; });
    });

    // ---- Campos de fecha ----
    // Abre el calendario al pulsar en cualquier parte del campo, también en el icono
    // (por defecto algunos navegadores solo lo abren desde el icono).
    // Se anula la acción normal del clic: si no, al pulsar el icono el navegador abría
    // el calendario y showPicker lo volvía a cerrar, y parecía que el icono no hacía nada.
    document.addEventListener('click', function (e) {
        const campo = e.target.closest('input[type="date"]');
        if (!campo || campo.disabled || campo.readOnly || typeof campo.showPicker !== 'function') return;
        e.preventDefault();
        try { campo.showPicker(); } catch (err) { /* navegador sin soporte: se escribe a mano */ }
    });
})();
