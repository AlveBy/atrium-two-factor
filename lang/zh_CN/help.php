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
            'summary' => '密码之后的第二步：身份验证器应用、通行密钥，或通过电子邮件、短信发送的验证码。',
            'about' => '“我的登录安全”包含您自己的验证方式、恢复码和受信任的设备。“登录日志”列出登录、错误的回答、锁定和更改，并附有 IP 地址。“两步验证重置”用于帮助丢失手机或密钥的人。谁必须通过第二步，在“模块”中本模块的设置里设置。',
            'steps' => [
                '打开“我的登录安全”，设置应用或添加通行密钥。',
                '把恢复码保存在安全的地方：它们只显示一次。',
                '如果有人丢失了手机或密钥，在“两步验证重置”中找到他并点击“重置”。',
            ],
            'related' => ['users', 'social'],
        ],
    ],
];
