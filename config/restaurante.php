<?php

/*
|--------------------------------------------------------------------------
| Reglas del restaurante (supuestos iniciales, a confirmar con el cliente)
|--------------------------------------------------------------------------
| Los días usan numeración ISO: 1 = lunes ... 7 = domingo.
| Cambiar una regla de negocio = cambiar este archivo, sin tocar código.
*/

return [
    // Datos del restaurante. SON FICTICIOS: la web es una demostración para el proyecto de fin de grado.
    'nombre' => 'La Senda del Buen Comer',
    'nombre_completo' => 'Restaurante La Senda del Buen Comer',
    'titular' => 'La Senda del Buen Comer S.L. (empresa ficticia)',
    'nif' => 'B00000000 (ficticio)',
    'direccion' => 'Plaza El Llanillo 123, 18350 Alomartes (Granada)',
    'email' => 'reservas@lasendadelbuencomer.test',
    'telefono' => '958 000 000',

    // Contraseñas de los usuarios de demostración que crea el seeder.
    // Las de aquí son solo para local (están en el repositorio, a la vista de todos).
    // En el servidor se ponen otras en .env.docker (DEMO_ADMIN_PASSWORD y DEMO_CLIENTE_PASSWORD).
    'demo' => [
        // «?:» y no un valor por defecto de env(): así una variable vacía también usa la de ejemplo
        'admin_password' => env('DEMO_ADMIN_PASSWORD') ?: 'Admin123!',
        'cliente_password' => env('DEMO_CLIENTE_PASSWORD') ?: 'Cliente123!',
    ],

    'max_comensales' => 10,
    'dias_antelacion' => 30,

    // Políticas de reserva (se muestran al cliente y algunas se aplican en el código)
    'minutos_cortesia' => 15,          // tiempo que se guarda la mesa si el cliente llega tarde
    'horas_minimas_cancelacion' => 2,  // el cliente puede cancelar online hasta X horas antes
    'minutos_minimos_antelacion' => 30, // no se reserva para dentro de menos de X minutos

    'zonas' => ['interior', 'terraza'],

    // Idiomas de la web (código => nombre en su propio idioma). El primero es el de por defecto.
    'idiomas' => ['es' => 'Español', 'en' => 'English'],

    // Días de cierre semanal
    'dias_cerrados' => [1], // lunes

    // Horario de cada turno por día de la semana: [inicio, fin] (última hora admitida = fin)
    'horarios' => [
        2 => ['comida' => ['13:00', '16:00'], 'cena' => ['20:00', '23:00']],
        3 => ['comida' => ['13:00', '16:00'], 'cena' => ['20:00', '23:00']],
        4 => ['comida' => ['13:00', '16:00'], 'cena' => ['20:00', '23:00']],
        5 => ['comida' => ['13:00', '16:00'], 'cena' => ['20:00', '23:30']],
        6 => ['comida' => ['13:00', '16:00'], 'cena' => ['20:00', '23:30']],
        7 => ['comida' => ['13:00', '16:00'], 'cena' => ['20:00', '23:30']],
    ],
];
