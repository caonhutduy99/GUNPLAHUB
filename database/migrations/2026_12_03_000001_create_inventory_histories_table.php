<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_histories', function (Blueprint $table) {
            $table->id();
            $table->string('product_sku', 50);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 20);
            $table->unsignedInteger('old_stock');
            $table->unsignedInteger('new_stock');
            $table->integer('quantity');
            $table->string('supplier')->nullable();
            $table->string('note')->nullable();
            $table->string('reference_id')->nullable();
            $table->timestamps();

            $table->foreign('product_sku')->references('sku')->on('products')->restrictOnDelete();
            $table->index(['product_sku', 'type']);
            $table->index('reference_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_histories');
    }
};
