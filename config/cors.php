<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['POST, GET, OPTIONS, PUT, DELETE, PATCH'],

    'allowed_origins' => explode(',', env('CORS_ALLOWED_ORIGINS',  'example-project.net')),

    'allowed_origins_patterns' => [],

    'allowed_headers' => [
        'Access-Control-Allow-Origin',
        'Access-Control-Allow-Headers',
        'Content-Type',
        'X-Requested-With',
        'Authorization',
        'X-XSRF-TOKEN',
        'Accept',
        'Origin',
    ],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,
];



