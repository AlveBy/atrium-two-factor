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
            'summary' => 'パスワードの後の第 2 の手順です。認証アプリ、パスキー、メールや SMS のコードを使います。',
            'about' => '「ログインのセキュリティ」には、あなた自身の確認方法、リカバリーコード、信頼済みデバイスがあります。「ログイン履歴」には、ログイン、誤った入力、ロック、変更が IP アドレスとともに表示されます。「2段階認証のリセット」は、電話やキーをなくした人のためのものです。誰に第 2 の手順を求めるかは、「モジュール」にあるこのモジュールの設定で決めます。',
            'steps' => [
                '「ログインのセキュリティ」を開き、アプリを設定するかパスキーを追加します。',
                'リカバリーコードを安全な場所に保存します。表示されるのは一度だけです。',
                '電話やキーをなくした人がいたら、「2段階認証のリセット」でその人を探して「リセット」を押します。',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
