<?php

return [
    // getEstelam4 endpoint. The document's curl sample uses /ctx/gw/sabteahval/iws/1.0/getEstelam4
    // (the document's table prints /ctx/gw/sabtEstelam/1.0/getEstelam4; the path is case-sensitive — confirm with the provider.)
    'base_url'   => env('SABTEAHVAL_BASE_URL', 'https://gservices.nix.gov.ir'),
    'path'       => env('SABTEAHVAL_E4_PATH', '/ctx/gw/sabteahval/iws/1.0/getEstelam4'),

    // Headers (issued by the provider organization)
    'user_key'   => env('SABTEAHVAL_USER_KEY'),
    'bundle_id'  => env('SABTEAHVAL_BUNDLE_ID'),

    // arg0/arg1: service-client username/password — arg2/arg3: provider UserId and SerialKey
    'username'   => env('SABTEAHVAL_USERNAME'),
    'password'   => env('SABTEAHVAL_PASSWORD'),
    'kayhan_user_id'    => env('SABTEAHVAL_KAYHAN_USER_ID'),
    'kayhan_serial_key' => env('SABTEAHVAL_KAYHAN_SERIAL_KEY'),

    'timeout'         => (int) env('SABTEAHVAL_TIMEOUT', 15),
    'connect_timeout' => (int) env('SABTEAHVAL_CONNECT_TIMEOUT', 5),

    // Request throttle on our side (per client)
    'throttle'   => env('SABTEAHVAL_THROTTLE', '6,1'),

    // How long a verified inquiry result stays valid in the session (minutes)
    'session_ttl_minutes' => (int) env('SABTEAHVAL_SESSION_TTL', 60),
];
