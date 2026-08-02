<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Ban phim', 'description' => 'Danh mục bàn phím cơ và văn phòng'],
            ['name' => 'Chuot', 'description' => 'Danh mục chuột không dây và gaming'],
            ['name' => 'Man hinh', 'description' => 'Danh mục màn hình máy tính'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}