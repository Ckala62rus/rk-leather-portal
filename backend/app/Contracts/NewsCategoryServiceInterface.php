<?php

namespace App\Contracts;

use App\Models\NewsCategory;
use Illuminate\Support\Collection;

/**
 * Интерфейс сервиса категорий новостей
 */
interface NewsCategoryServiceInterface
{
    /**
     * Получить все категории с количеством новостей
     * 
     * @return Collection
     */
    public function getAllCategoriesWithCount(): Collection;

    /**
     * Получить категорию по ID
     * 
     * @param int $id
     * @return NewsCategory|null
     */
    public function getCategoryById(int $id): ?NewsCategory;
}
