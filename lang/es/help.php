<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the two-factor sign-in's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/two-factor',

    'pages' => [
        'two-factor' => [
            'summary' => 'Un segundo paso después de la contraseña: una aplicación de autenticación, una llave de acceso o un código por correo o SMS.',
            'about' => '«Seguridad de mi inicio de sesión» reúne sus propias formas de confirmar, los códigos de recuperación y los dispositivos de confianza. «Registro de accesos» enumera los inicios de sesión, las respuestas incorrectas, los bloqueos y los cambios, con la dirección IP. «Restablecimientos en dos pasos» es para quien ha perdido su teléfono o su llave. Quién debe pasar el segundo paso se define en los ajustes del módulo, en «Módulos».',
            'steps' => [
                'Abra «Seguridad de mi inicio de sesión» y configure una aplicación o añada una llave de acceso.',
                'Guarde los códigos de recuperación en un lugar seguro: solo se muestran una vez.',
                'Si alguien ha perdido su teléfono o su llave, búsquelo en «Restablecimientos en dos pasos» y pulse «Restablecer».',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
