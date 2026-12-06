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
