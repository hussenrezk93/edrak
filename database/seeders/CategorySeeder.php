<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::query()->delete();

        $categories = [
            [
                'name_ar' => 'تعليميه',
                'name_en' => 'Educational',
                'slug' => 'educational',
            ],
            [
                'name_ar' => 'دينيه',
                'name_en' => 'Religious',
                'slug' => 'religious',
            ],
            [
                'name_ar' => 'مهارات',
                'name_en' => 'Skills',
                'slug' => 'skills',
            ],
            [
                'name_ar' => 'ثقافيه',
                'name_en' => 'Cultural',
                'slug' => 'cultural',
            ],
            [
                'name_ar' => 'برمجيه',
                'name_en' => 'Programming',
                'slug' => 'programming',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}