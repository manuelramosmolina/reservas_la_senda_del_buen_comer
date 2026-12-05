<?php

/*
| Mensajes en español de la regla de contraseña segura (Password::defaults, en AppServiceProvider).
| El resto de mensajes de validación se escriben en cada formulario.
*/

return [
    'password' => [
        'mixed' => 'La contraseña debe tener al menos una mayúscula y una minúscula.',
        'letters' => 'La contraseña debe tener al menos una letra.',
        'numbers' => 'La contraseña debe tener al menos un número.',
        'symbols' => 'La contraseña debe tener al menos un símbolo, por ejemplo ! @ # $.',
        'uncompromised' => 'Esa contraseña ha aparecido en filtraciones de datos. Elige otra.',
    ],
];
