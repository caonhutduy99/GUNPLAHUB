<?php

// Thông tin cửa hàng, khai báo trong file .env (SHOP_ADDRESS, SHOP_EMAIL...)
return [
    'name' => env('SHOP_NAME', 'GunplaHub'),
    'address' => env('SHOP_ADDRESS', ''),
    'phone' => env('SHOP_PHONE', '0815432780'),
    'email' => env('SHOP_EMAIL', ''),

    // Các cam kết (không bấm được).
    'commitments' => [
        ['icon' => 'badge-check', 'text' => 'Sản phẩm chính hãng'],
        ['icon' => 'package-open', 'text' => 'Kiểm tra khi nhận hàng'],
        ['icon' => 'refresh-cw', 'text' => 'Hoàn tiền nếu sản phẩm không đúng mô tả'],
    ],
];
