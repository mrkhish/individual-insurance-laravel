<?php

/**
 * "CustomerHasShebaId" — Central Bank (via the government services gateway) check that an IBAN (Sheba)
 * belongs to a given national ID. Credentials come from .env only.
 */
return [
    // Set to false ONLY on a dev server that has no credentials yet. When false, the Sheba check is
    // skipped everywhere (controller + order step). Always true in production.
    'enabled' => (bool) env('GSB_ENABLED', true),

    'base_url'  => env('GSB_BASE_URL', env('SABTEAHVAL_BASE_URL', 'https://gservices.nix.gov.ir')),
    'user_key'  => env('GSB_USER_KEY', env('SABTEAHVAL_USER_KEY')),
    'bundle_id' => env('GSB_BUNDLE_ID', env('SABTEAHVAL_BUNDLE_ID')),

    // Basic-auth pair issued by the Central Bank; sent as X_Authorization: Basic base64(user:pass)
    'cbi_username' => env('GSB_CBI_USERNAME'),
    'cbi_password' => env('GSB_CBI_PASSWORD'),

    'timeout'         => (int) env('GSB_TIMEOUT', 20),
    'connect_timeout' => (int) env('GSB_CONNECT_TIMEOUT', 10),

    // A verified Sheba stays valid in the session for this long
    'session_ttl_minutes' => (int) env('GSB_SESSION_TTL', 60),

    // Path from the provider document (relative to base_url)
    'endpoints' => [
        'customer_has_sheba' => env('GSB_EP_CUSTOMER_HAS_SHEBA', '/ctx/gw/cbiir/tatbigh/1.0/SayahEstelam/CustomerHasShebaId'),
    ],
];
