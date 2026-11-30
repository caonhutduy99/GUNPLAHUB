<?php

use Illuminate\Support\Str;

return [

    // Nơi lưu phiên đăng nhập.

    'driver' => env('SESSION_DRIVER', 'database'),

    // Thời gian phiên được giữ khi không hoạt động, tính bằng phút.

    'lifetime' => (int) env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    // Mã hóa dữ liệu phiên trước khi lưu.

    'encrypt' => env('SESSION_ENCRYPT', false),

    // Thư mục lưu phiên khi dùng driver file.

    'files' => storage_path('framework/sessions'),

    // Kết nối database hoặc Redis dùng để lưu phiên.

    'connection' => env('SESSION_CONNECTION'),

    // Bảng lưu phiên khi dùng driver database.

    'table' => env('SESSION_TABLE', 'sessions'),

    // Cache store dùng cho các driver phiên dựa trên cache.

    'store' => env('SESSION_STORE'),

    // Xác suất dọn phiên hết hạn trong mỗi yêu cầu.

    'lottery' => [2, 100],

    // Tên cookie của phiên.

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug((string) env('APP_NAME', 'laravel')).'-session'
    ),

    // Đường dẫn được gửi kèm cookie của phiên.

    'path' => env('SESSION_PATH', '/'),

    // Tên miền được nhận cookie của phiên.

    'domain' => env('SESSION_DOMAIN'),

    // Chỉ gửi cookie qua HTTPS khi bật tùy chọn này.

    'secure' => env('SESSION_SECURE_COOKIE'),

    // Ngăn JavaScript đọc cookie của phiên.

    'http_only' => env('SESSION_HTTP_ONLY', true),

    // Quy định khi nào cookie được gửi trong yêu cầu từ trang khác.

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    // Tách cookie theo website cấp cao nhất khi bật tùy chọn này.

    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

    // Định dạng lưu dữ liệu phiên. JSON chỉ hỗ trợ kiểu dữ liệu cơ bản.

    'serialization' => 'json',

];
