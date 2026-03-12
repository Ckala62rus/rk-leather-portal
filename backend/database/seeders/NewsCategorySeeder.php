<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NewsCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Новости компании',
            'Объявления',
            'События',
            'Важные сообщения',
            'HR новости',
            'Производство',
        ];

        foreach ($categories as $category) {
            DB::table('news_categories')->insert([
                'name' => $category,
                'slug' => Str::slug($category),
                'description' => "Категория: {$category}",
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
