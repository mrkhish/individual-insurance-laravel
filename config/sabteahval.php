<?php

return [
    'base_url'  => env('SABTEAHVAL_BASE_URL', 'https://gservices.nix.gov.ir'),
    'user_key'  => env('SABTEAHVAL_USER_KEY'),
    'bundle_id' => env('SABTEAHVAL_BUNDLE_ID'),

    // service-client credentials (arg0/arg1) and provider (Keyhan) credentials (arg2/arg3)
    'consumer_username' => env('SABTEAHVAL_CONSUMER_USERNAME'),
    'consumer_password' => env('SABTEAHVAL_CONSUMER_PASSWORD'),
    'keyhan_user_id'    => env('SABTEAHVAL_KEYHAN_USER_ID'),
    'keyhan_serial_id'  => env('SABTEAHVAL_KEYHAN_SERIAL_ID'),

    'timeout'         => (int) env('SABTEAHVAL_TIMEOUT', 30),
    'connect_timeout' => (int) env('SABTEAHVAL_CONNECT_TIMEOUT', 10),
    'retry_times'     => (int) env('SABTEAHVAL_RETRY_TIMES', 1),
    'retry_sleep_ms'  => (int) env('SABTEAHVAL_RETRY_SLEEP', 200),

    // Path of each service on the gateway (relative to base_url).
    // Paths are case-sensitive — confirm the exact value with your provider.
    'endpoints' => [
        'get_estelam3' => env('SABTEAHVAL_EP_ESTELAM3', '/ctx/gw/sabteahval/iws/1.0/getEstelam3'),
    ],
];
