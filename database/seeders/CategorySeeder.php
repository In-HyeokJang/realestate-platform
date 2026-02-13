<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => '아파트', 'slug' => 'apartment', 'description' => '아파트 매물', 'order' => 1],
            ['name' => '빌라', 'slug' => 'villa', 'description' => '빌라/연립/다세대 매물', 'order' => 2],
            ['name' => '오피스텔', 'slug' => 'officetel', 'description' => '오피스텔 매물', 'order' => 3],
            ['name' => '단독주택', 'slug' => 'house', 'description' => '단독/다가구 주택', 'order' => 4],
            ['name' => '상가', 'slug' => 'commercial', 'description' => '상가/사무실', 'order' => 5],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
