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
            'summary' => 'Другий крок після пароля: застосунок-автентифікатор, ключ доступу або код поштою чи SMS.',
            'about' => '«Безпека мого входу» містить ваші способи підтвердження, резервні коди й довірені пристрої. «Журнал входів» перелічує входи, неправильні відповіді, блокування й зміни, з IP-адресою. «Скидання двофакторного входу» — для того, хто втратив телефон або ключ. Хто має проходити другий крок, задається в налаштуваннях модуля в розділі «Модулі».',
            'steps' => [
                'Відкрийте «Безпека мого входу» й налаштуйте застосунок або додайте ключ доступу.',
                'Збережіть резервні коди в надійному місці: їх показують лише один раз.',
                'Якщо хтось втратив телефон або ключ, знайдіть його в «Скидання двофакторного входу» й натисніть «Скинути».',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
