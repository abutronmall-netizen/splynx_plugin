<?php

declare(strict_types=1);

return [
    'enabled' => env('EXAMPLE_GATEWAY_ENABLED', false),
    'base_url' => env('EXAMPLE_GATEWAY_BASE_URL', 'https://api.examplepay.test'),
    'api_key' => env('EXAMPLE_GATEWAY_API_KEY', ''),
    'timeout' => env('EXAMPLE_GATEWAY_TIMEOUT', 10),

    'webhook' => [
        'secret' => env('EXAMPLE_GATEWAY_WEBHOOK_SECRET', ''),
        'route' => '/api/example-gateway/webhook',
    ],
];
