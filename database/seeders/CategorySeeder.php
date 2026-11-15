<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // [tên danh mục, nhóm, thứ tự hiển thị]
        $categories = [
            ['Gunpla EG', Category::KIND_GUNPLA, 1],
            ['Gunpla HG', Category::KIND_GUNPLA, 2],
            ['Gunpla RG', Category::KIND_GUNPLA, 3],
            ['Gunpla MG', Category::KIND_GUNPLA, 4],
            ['Gunpla PG', Category::KIND_GUNPLA, 5],

            ['Bút sơn & kẻ line', Category::KIND_TOOLS, 10],
            ['Kìm cắt (Nipper)', Category::KIND_TOOLS, 11],
            ['Top coat & sơn phủ', Category::KIND_TOOLS, 12],
            ['Keo dán', Category::KIND_TOOLS, 13],
            ['Cement', Category::KIND_TOOLS, 14],
            ['Action Base', Category::KIND_TOOLS, 15],
            ['Display Box', Category::KIND_TOOLS, 16],

            ['Dragon Ball', Category::KIND_FIGURES, 20],
            ['One Piece', Category::KIND_FIGURES, 21],
            ['30MS', Category::KIND_FIGURES, 22],
            ['Neon Genesis Evangelion', Category::KIND_FIGURES, 23],
            ['Kotobukiya Frame Arms Girl (FAG)', Category::KIND_FIGURES, 24],
            ['Suyata Model', Category::KIND_FIGURES, 25],
        ];

        // Migration đã chèn sẵn các danh mục dụng cụ/nhân vật nên dùng updateOrCreate để không bị trùng.
        foreach ($categories as [$name, $kind, $sort]) {
            Category::updateOrCreate(['name' => $name], ['kind' => $kind, 'sort_order' => $sort]);
        }
    }
}
