<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tạo hoặc cập nhật cấu trúc bảng.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE payments MODIFY payment_method ENUM('COD', 'VNPAY', 'VIETQR', 'MOMO') NOT NULL");
        }
    }

    /**
     * Hoàn tác thay đổi cấu trúc bảng.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE payments MODIFY payment_method ENUM('COD', 'VNPAY', 'MOMO') NOT NULL");
        }
    }
};
