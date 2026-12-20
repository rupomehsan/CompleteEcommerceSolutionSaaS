<?php

/*
|--------------------------------------------------------------------------
| Online payment for SaaS subscriptions
|--------------------------------------------------------------------------
| Leave SAAS_PAYMENT_GATEWAY empty to use manual bKash/Nagad TrxID only.
| SSLCommerz sandbox credentials: https://developer.sslcommerz.com/registration/
*/

return [
    'gateway' => env('SAAS_PAYMENT_GATEWAY'),            // "sslcommerz" or empty

    'sslcommerz' => [
        'store_id'       => env('SSLCOMMERZ_STORE_ID'),
        'store_password' => env('SSLCOMMERZ_STORE_PASSWORD'),
        'sandbox'        => (bool) env('SSLCOMMERZ_SANDBOX', true),
        'sandbox_url'    => 'https://sandbox.sslcommerz.com',
        'live_url'       => 'https://securepay.sslcommerz.com',
    ],
];
