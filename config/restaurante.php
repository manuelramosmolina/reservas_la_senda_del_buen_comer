<?php

/*
|--------------------------------------------------------------------------
| Reglas del restaurante (supuestos iniciales, a confirmar con el cliente)
|--------------------------------------------------------------------------
| Los días usan numeración ISO: 1 = lunes ... 7 = domingo.
| Cambiar una regla de negocio = cambiar este archivo, sin tocar código.
*/

return [
    'max_comensales' => 10,
    'dias_antelacion' => 30,

    'zonas' => ['interior', 'terraza'],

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
