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
            'summary' => 'Uma segunda etapa depois da senha: um app autenticador, uma chave de acesso ou um código por e-mail ou SMS.',
            'about' => '“Segurança do meu login” reúne as suas formas de confirmação, os códigos de recuperação e os dispositivos confiáveis. “Registro de acessos” lista logins, respostas erradas, bloqueios e alterações, com o endereço IP. “Redefinições em duas etapas” serve para quem perdeu o celular ou a chave. Quem precisa passar pela segunda etapa é definido nas configurações do módulo, em “Módulos”.',
            'steps' => [
                'Abra “Segurança do meu login” e configure um app ou adicione uma chave de acesso.',
                'Guarde os códigos de recuperação em um lugar seguro: eles são mostrados só uma vez.',
                'Se alguém perdeu o celular ou a chave, encontre a pessoa em “Redefinições em duas etapas” e clique em “Redefinir”.',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
