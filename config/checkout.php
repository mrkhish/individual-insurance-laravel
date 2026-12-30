<?php

/** Step 4: contract confirmation. */
return [
    // Version recorded with the customer's acceptance of the contract text
    'contract_version' => env('CHECKOUT_CONTRACT_VERSION', '1.0'),

    // The accepted contract/quote is valid for this many hours; after that the customer must confirm again
    'contract_valid_hours' => (int) env('CHECKOUT_CONTRACT_HOURS', 24),
];
