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
            'summary' => 'Un secondo passaggio dopo la password: un’app di autenticazione, una passkey o un codice via e-mail o SMS.',
            'about' => '«Sicurezza del mio accesso» contiene i tuoi metodi di conferma, i codici di recupero e i dispositivi attendibili. «Registro degli accessi» elenca accessi, risposte errate, blocchi e modifiche, con l’indirizzo IP. «Reimpostazioni in due passaggi» serve per chi ha perso il telefono o la chiave. Chi deve superare il secondo passaggio si imposta nelle impostazioni del modulo, in «Moduli».',
            'steps' => [
                'Apri «Sicurezza del mio accesso» e configura un’app o aggiungi una passkey.',
                'Conserva i codici di recupero in un posto sicuro: vengono mostrati una sola volta.',
                'Se qualcuno ha perso il telefono o la chiave, trovalo in «Reimpostazioni in due passaggi» e premi «Reimposta».',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
