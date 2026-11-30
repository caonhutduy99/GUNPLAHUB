<?php

return [

    // Tên ứng dụng.

    'name' => env('APP_NAME', 'Laravel'),

    // Môi trường chạy, lấy từ APP_ENV.

    'env' => env('APP_ENV', 'production'),

    // Bật hoặc tắt trang lỗi chi tiết.

    'debug' => (bool) env('APP_DEBUG', false),

    // URL gốc dùng khi tạo đường dẫn từ dòng lệnh.

    'url' => env('APP_URL', 'http://localhost'),

    // Múi giờ của ứng dụng.

    'timezone' => 'Asia/Ho_Chi_Minh',

    // Ngôn ngữ mặc định và ngôn ngữ dự phòng.

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    // Khóa mã hóa và các khóa cũ dùng để giải mã dữ liệu.

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    // Cách lưu trạng thái bảo trì.

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
