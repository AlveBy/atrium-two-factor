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
            'summary' => 'Ein zweiter Schritt nach dem Passwort: eine Authenticator-App, ein Passkey oder ein Code per E-Mail oder SMS.',
            'about' => '„Meine Anmeldesicherheit“ enthält Ihre eigenen Bestätigungswege, Wiederherstellungscodes und vertrauenswürdigen Geräte. „Anmeldeprotokoll“ listet Anmeldungen, falsche Eingaben, Sperren und Änderungen mit der IP-Adresse auf. „Zwei-Faktor-Zurücksetzungen“ ist für jemanden, der sein Telefon oder seinen Schlüssel verloren hat. Wer den zweiten Schritt durchlaufen muss, legen Sie in den Einstellungen des Moduls unter „Module“ fest.',
            'steps' => [
                'Öffnen Sie „Meine Anmeldesicherheit“ und richten Sie eine App ein oder fügen Sie einen Passkey hinzu.',
                'Bewahren Sie die Wiederherstellungscodes an einem sicheren Ort auf: Sie werden nur einmal angezeigt.',
                'Hat jemand sein Telefon oder seinen Schlüssel verloren, suchen Sie die Person unter „Zwei-Faktor-Zurücksetzungen“ und klicken Sie auf „Zurücksetzen“.',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
