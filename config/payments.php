<?php

return [
    'sandbox' => (bool) env('PAYMENTS_SANDBOX', true),
    'webhook_token' => env('PAYMENT_WEBHOOK_TOKEN', 'local-demo-token'),
    'vnpay' => [
        'url' => env('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),
        'tmn_code' => env('VNPAY_TMN_CODE'),
        'hash_secret' => env('VNPAY_HASH_SECRET'),
    ],
    'momo' => [
        'endpoint' => env('MOMO_ENDPOINT', 'https://test-payment.momo.vn/v2/gateway/api/create'),
        'partner_code' => env('MOMO_PARTNER_CODE'),
        'access_key' => env('MOMO_ACCESS_KEY'),
        'secret_key' => env('MOMO_SECRET_KEY'),
    ],
    'vietqr' => [
        'bank_id' => env('VIETQR_BANK_ID', '970422'),
        'account_number' => env('VIETQR_ACCOUNT_NUMBER', '0000000000'),
        'account_name' => env('VIETQR_ACCOUNT_NAME', 'GUNPLAHUB DEMO'),
    ],
];
