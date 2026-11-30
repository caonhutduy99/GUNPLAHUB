<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tạo hoặc cập nhật cấu trúc bảng.
     */
    public function up(): void
    {
        Schema::create('wishlist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('product_sku', 50);
            $table->timestamps();

            $table->foreign('product_sku')->references('sku')->on('products')->cascadeOnDelete();
            $table->unique(['user_id', 'product_sku']);
        });
    }

    /**
     * Hoàn tác thay đổi cấu trúc bảng.
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlist_items');
    }
};
