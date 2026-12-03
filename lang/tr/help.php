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
            'summary' => 'Paroladan sonra ikinci bir adım: doğrulama uygulaması, geçiş anahtarı ya da e-posta veya SMS ile gelen kod.',
            'about' => '“Giriş güvenliğim”, kendi doğrulama yöntemlerinizi, kurtarma kodlarınızı ve güvenilir cihazlarınızı içerir. “Giriş günlüğü”; girişleri, yanlış yanıtları, kilitlenmeleri ve değişiklikleri IP adresiyle birlikte listeler. “İki adımlı giriş sıfırlama”, telefonunu veya anahtarını kaybeden kişiler içindir. İkinci adımı kimin geçmesi gerektiği “Modüller” altındaki modül ayarlarında belirlenir.',
            'steps' => [
                '“Giriş güvenliğim” bölümünü açın ve bir uygulama ayarlayın ya da bir geçiş anahtarı ekleyin.',
                'Kurtarma kodlarını güvenli bir yere kaydedin: yalnızca bir kez gösterilirler.',
                'Biri telefonunu veya anahtarını kaybettiyse onu “İki adımlı giriş sıfırlama” bölümünde bulun ve “Sıfırla” düğmesine basın.',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
