<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Danh mục dụng cụ và mô hình nhân vật được thêm mới (tên => thứ tự hiển thị). */
    private const TOOLS = [
        'Bút sơn & kẻ line' => 10,
        'Kìm cắt (Nipper)' => 11,
        'Top coat & sơn phủ' => 12,
        'Keo dán' => 13,
        'Cement' => 14,
        'Action Base' => 15,
        'Display Box' => 16,
    ];

    private const FIGURES = [
        'Dragon Ball' => 20,
        'One Piece' => 21,
        '30MS' => 22,
        'Neon Genesis Evangelion' => 23,
        'Kotobukiya Frame Arms Girl (FAG)' => 24,
        'Suyata Model' => 25,
    ];

    /** Ba danh mục phụ kiện cũ: được thay bằng danh sách dụng cụ mới nếu chưa có sản phẩm nào. */
    private const OLD_ACCESSORIES = [
        'Decal nước – WaterSlide Decal',
        'Sơn – Paint Color',
        'Dụng cụ – Tools',
    ];

    public function up(): void
    {
        // 1. Nhóm danh mục: gunpla (Gundam/Mecha), tools (dụng cụ), figures (mô hình nhân vật)
        Schema::table('categories', function (Blueprint $table) {
            $table->string('kind', 20)->default('gunpla')->after('name')->index();
        });

        DB::table('categories')->where('name', 'not like', 'Gunpla%')->update(['kind' => 'tools']);

        // 2. Danh mục phụ kiện cũ không có sản phẩm thì bỏ đi (đã được thay bằng danh sách mới)
        foreach (self::OLD_ACCESSORIES as $name) {
            $id = DB::table('categories')->where('name', $name)->value('id');
            if ($id && ! DB::table('products')->where('category_id', $id)->exists()) {
                DB::table('categories')->where('id', $id)->delete();
            }
        }

        // 3. Thêm danh mục mới (updateOrInsert nên chạy lại không bị trùng)
        $now = now();
        foreach ([['tools', self::TOOLS], ['figures', self::FIGURES]] as [$kind, $items]) {
            foreach ($items as $name => $sort) {
                DB::table('categories')->updateOrInsert(
                    ['name' => $name],
                    ['kind' => $kind, 'sort_order' => $sort, 'created_at' => $now, 'updated_at' => $now]
                );
            }
        }

        // 4. Nội dung sản phẩm: đánh dấu nổi bật, mô tả và phụ kiện đi kèm (do admin nhập)
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('status')->index();
            $table->text('description')->nullable()->after('is_featured');
            $table->text('accessories')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['is_featured']);
            $table->dropColumn(['is_featured', 'description', 'accessories']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex(['kind']);
            $table->dropColumn('kind');
        });
    }
};
