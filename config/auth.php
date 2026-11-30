<?php

use App\Models\User;

return [

    // Cách đăng nhập và đặt lại mật khẩu mặc định.

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    // Cách xác định người dùng đã đăng nhập.

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    // Nguồn dữ liệu tài khoản.

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', User::class),
        ],

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    // Bảng token, hạn dùng tính bằng phút và thời gian chờ gửi lại tính bằng giây.

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    // Thời gian xác nhận mật khẩu còn hiệu lực, tính bằng giây.

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
