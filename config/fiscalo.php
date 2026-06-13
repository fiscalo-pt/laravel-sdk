<?php

return [
    'api_key' => env('FISCALO_API_KEY'),
    'base_url' => env('FISCALO_BASE_URL', 'https://api.fiscalo.pt/v1'),
    'timeout' => (int) env('FISCALO_TIMEOUT', 30),
];
