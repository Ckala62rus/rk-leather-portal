<?php

namespace Database\Factories;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика новостей
 */
class NewsFactory extends Factory
{
    protected $model = News::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(6),
            'content' => $this->faker->paragraph(3),
            'category_id' => NewsCategory::factory(),
            'author_id' => null,
            'is_published' => true,
            'views_count' => $this->faker->numberBetween(0, 500),
        ];
    }
}
