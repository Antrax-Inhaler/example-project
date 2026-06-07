<?php


return [
    'environment'    => env('BRAINTREE_ENVIRONMENT', 'sandbox'),
    'merchantId'   => env('BRAINTREE_MERCHANTID'),
    'publicKey'    => env('BRAINTREE_PUBLIC_KEY'),
    'privateKey'   => env('BRAINTREE_PRIVATE_KEY'),

    'plans'=> [
        'Monthly' => 1,
        'Yearly' => 2,
    ]
];
