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
            'summary' => 'Paroldan keyingi ikkinchi qadam: autentifikator ilovasi, kirish kaliti yoki pochta yoxud SMS orqali kod.',
            'about' => '«Mening kirish xavfsizligim»da tasdiqlashning oʻz usullaringiz, zaxira kodlar va ishonchli qurilmalar bor. «Kirishlar jurnali» kirishlar, notoʻgʻri javoblar, bloklashlar va oʻzgarishlarni IP manzil bilan sanab oʻtadi. «Ikki bosqichli kirishni tiklash» telefoni yoki kalitini yoʻqotgan kishi uchun. Ikkinchi qadamdan kim oʻtishi shartligi «Modullar» boʻlimidagi modul sozlamalarida belgilanadi.',
            'steps' => [
                '«Mening kirish xavfsizligim»ni oching va ilovani sozlang yoki kirish kalitini qoʻshing.',
                'Zaxira kodlarni xavfsiz joyda saqlang: ular faqat bir marta koʻrsatiladi.',
                'Kimdir telefoni yoki kalitini yoʻqotgan boʻlsa, uni «Ikki bosqichli kirishni tiklash»dan toping va «Tiklash»ni bosing.',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
