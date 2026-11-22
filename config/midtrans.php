<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Merchant Configuration
    |--------------------------------------------------------------------------
    */
    'merchant_id' => env('MIDTRANS_MERCHANT_ID', ''),
    'server_key'  => env('MIDTRANS_SERVER_KEY', ''),
    'client_key'  => env('MIDTRANS_CLIENT_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Environment Settings
    |--------------------------------------------------------------------------
    | Set to true for Production Environment, false for Sandbox.
    */
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),

    /*
    |--------------------------------------------------------------------------
    | Security & Feature Flags
    |--------------------------------------------------------------------------
    */
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds'       => env('MIDTRANS_IS_3DS', true),

    /*
    |--------------------------------------------------------------------------
    | Allowed Payment Channels (QRIS & Virtual Accounts)
    |--------------------------------------------------------------------------
    */
    'enabled_payments' => [
        'qris',
        'gopay',
        'shopeepay',
        'bca_va',
        'bni_va',
        'bri_va',
        'permata_va',
        'echannel', // Mandiri Bill Payment
        'other_va',
        'credit_card',
    ],
];

