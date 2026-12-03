<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the two-factor sign-in's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/two-factor',

    'pages' => [
        'two-factor' => [
            'summary' => 'A second step after the password: an authenticator app, a passkey, or a code by e-mail or SMS.',
            'about' => 'My sign-in security holds your own ways to confirm, recovery codes and trusted devices. Sign-in log lists sign-ins, wrong answers, lockouts and changes, with the IP address. Two-factor resets is for someone who lost their phone or key. Who must pass the second step is set in the module\'s settings, under Modules.',
            'steps' => [
                'Open My sign-in security and set up an app or add a passkey.',
                'Save the recovery codes somewhere safe: they are shown only once.',
                'If someone lost their phone or key, find them in Two-factor resets and press Reset.',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
