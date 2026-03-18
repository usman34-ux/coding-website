<?php

return [
    'currency' => env('PAYMENT_CURRENCY', 'PKR'),

    'packages' => [
        'starter_website' => [
            'name' => 'Starter Website',
            'amount' => 35000,
        ],
        'business_website' => [
            'name' => 'Business Website',
            'amount' => 75000,
        ],
        'ecommerce_website' => [
            'name' => 'Ecommerce Website',
            'amount' => 125000,
        ],
        'mobile_app' => [
            'name' => 'Mobile App',
            'amount' => 180000,
        ],
    ],

    'gateway_links' => [
        'jazzcash' => env('JAZZCASH_PAYMENT_LINK'),
        'easypaisa' => env('EASYPAISA_PAYMENT_LINK'),
        'stripe' => env('STRIPE_PAYMENT_LINK'),
        'paypal' => env('PAYPAL_PAYMENT_LINK'),
    ],
];
