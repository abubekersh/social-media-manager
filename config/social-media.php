<?php

return [
    'platforms' => [
        'facebook' => [
            'api_version' => 'v18.0',
            'default_fields' => ['id', 'message', 'permalink_url'],
            'rate_limit' => 200, // requests per hour
        ],
        'instagram' => [
            'api_version' => 'v18.0',
            'media_types' => ['IMAGE', 'CAROUSEL_ALBUM', 'VIDEO'],
            'rate_limit' => 200,
        ],
    ],

    'publishing' => [
        'max_attempts' => 3,
        'retry_delay' => 30, // seconds
        'timeout' => 30, // seconds per platform
    ],
];
