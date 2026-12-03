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
            'summary' => 'Drugi krok po haśle: aplikacja uwierzytelniająca, klucz dostępu albo kod e-mailem lub SMS-em.',
            'about' => '„Bezpieczeństwo mojego logowania” zawiera Twoje własne sposoby potwierdzania, kody odzyskiwania i zaufane urządzenia. „Dziennik logowań” wyświetla logowania, błędne odpowiedzi, blokady i zmiany, z adresem IP. „Resetowanie logowania dwuetapowego” jest dla kogoś, kto zgubił telefon lub klucz. Kto musi przejść drugi krok, ustawia się w ustawieniach modułu, w sekcji „Moduły”.',
            'steps' => [
                'Otwórz „Bezpieczeństwo mojego logowania” i skonfiguruj aplikację lub dodaj klucz dostępu.',
                'Zapisz kody odzyskiwania w bezpiecznym miejscu: są pokazywane tylko raz.',
                'Jeśli ktoś zgubił telefon lub klucz, znajdź go w „Resetowanie logowania dwuetapowego” i naciśnij „Zresetuj”.',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
