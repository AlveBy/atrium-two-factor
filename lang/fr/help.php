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
            'summary' => 'Une seconde étape après le mot de passe : une application d’authentification, une clé d’accès, ou un code par e-mail ou SMS.',
            'about' => '« La sécurité de ma connexion » regroupe vos propres moyens de confirmation, vos codes de récupération et vos appareils de confiance. « Journal des connexions » liste les connexions, les mauvaises réponses, les blocages et les modifications, avec l’adresse IP. « Réinitialisations en deux étapes » sert à aider quelqu’un qui a perdu son téléphone ou sa clé. Qui doit passer la seconde étape se règle dans les réglages du module, sous « Modules ».',
            'steps' => [
                'Ouvrez « La sécurité de ma connexion » et configurez une application ou ajoutez une clé d’accès.',
                'Conservez les codes de récupération en lieu sûr : ils ne sont affichés qu’une fois.',
                'Si quelqu’un a perdu son téléphone ou sa clé, retrouvez-le dans « Réinitialisations en deux étapes » et cliquez sur « Réinitialiser ».',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
