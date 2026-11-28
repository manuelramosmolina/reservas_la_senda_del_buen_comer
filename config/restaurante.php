<?php

/*
|--------------------------------------------------------------------------
| Reglas del restaurante (supuestos iniciales, a confirmar con el cliente)
|--------------------------------------------------------------------------
| Los días usan numeración ISO: 1 = lunes ... 7 = domingo.
| Cambiar una regla de negocio = cambiar este archivo, sin tocar código.
*/

return [
    'telefono' => '626 70 21 86',

    'max_comensales' => 10,
    'dias_antelacion' => 30,

    // Políticas de reserva (se muestran al cliente y algunas se aplican en el código)
    'minutos_cortesia' => 15,          // tiempo que se guarda la mesa si el cliente llega tarde
    'horas_minimas_cancelacion' => 2,  // el cliente puede cancelar online hasta X horas antes
    'minutos_minimos_antelacion' => 30, // no se reserva para dentro de menos de X minutos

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
