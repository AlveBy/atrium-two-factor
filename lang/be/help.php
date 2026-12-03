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
            'summary' => 'Другі крок пасля пароля: праграма-аўтэнтыфікатар, ключ доступу або код па пошце ці SMS.',
            'about' => '«Бяспека майго ўваходу» змяшчае вашы спосабы пацвярджэння, рэзервовыя коды і давераныя прылады. «Журнал уваходаў» пералічвае ўваходы, няправільныя адказы, блакіроўкі і змены, з IP-адрасам. «Скід двухфактарнага ўваходу» — для таго, хто страціў тэлефон або ключ. Хто павінен праходзіць другі крок, задаецца ў наладах модуля ў раздзеле «Модулі».',
            'steps' => [
                'Адкрыйце «Бяспека майго ўваходу» і наладзьце праграму або дадайце ключ доступу.',
                'Захавайце рэзервовыя коды ў надзейным месцы: яны паказваюцца толькі адзін раз.',
                'Калі хтосьці страціў тэлефон або ключ, знайдзіце яго ў «Скід двухфактарнага ўваходу» і націсніце «Скінуць».',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
