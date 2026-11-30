<?php

return [
    'vapid' => [
        'subject' => env('VAPID_SUBJECT', 'mailto:directiva@aupfich.org'),
        'public_key' => env('VAPID_PUBLIC_KEY'),
        'private_key' => env('VAPID_PRIVATE_KEY'),
    ],

    'ttl' => (int) env('WEBPUSH_TTL', 86400),

    'urgency' => env('WEBPUSH_URGENCY', 'normal'),

    'timeout' => (int) env('WEBPUSH_TIMEOUT', 8),

    'connect_timeout' => (int) env('WEBPUSH_CONNECT_TIMEOUT', 4),

    'icon' => '/images/logo-aup.png',

    'badge' => '/images/logo-emblema.png',

    'send_in_testing' => (bool) env('WEBPUSH_SEND_IN_TESTING', false),
];
