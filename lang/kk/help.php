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
            'summary' => 'Құпиясөзден кейінгі екінші қадам: аутентификатор қолданбасы, кіру кілті немесе пошта не SMS арқылы код.',
            'about' => '«Менің кіру қауіпсіздігім» растаудың өз тәсілдеріңізді, сақтық кодтарын және сенімді құрылғыларды қамтиды. «Кіру журналы» кірулерді, қате жауаптарды, бұғаттауларды және өзгерістерді IP мекенжайымен тізеді. «Екі факторлы кіруді тастау» телефонын не кілтін жоғалтқан адамға арналған. Екінші қадамнан кімнің өтуі керегі «Модульдер» бөліміндегі модуль баптауларында беріледі.',
            'steps' => [
                '«Менің кіру қауіпсіздігім» бөлімін ашып, қолданбаны баптаңыз немесе кіру кілтін қосыңыз.',
                'Сақтық кодтарын сенімді жерге сақтаңыз: олар тек бір рет көрсетіледі.',
                'Біреу телефонын не кілтін жоғалтса, оны «Екі факторлы кіруді тастау» ішінен тауып, «Тастау» батырмасын басыңыз.',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
