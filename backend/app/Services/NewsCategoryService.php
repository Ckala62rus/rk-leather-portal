<?php

namespace App\Services;

use App\Contracts\NewsCategoryRepositoryInterface;
use App\Contracts\NewsCategoryServiceInterface;
use App\Models\NewsCategory;
use Illuminate\Support\Collection;

/**
 * Сервисный слой для работы с категориями новостей
 */
class NewsCategoryService implements NewsCategoryServiceInterface
{
    public function __construct(
        private readonly NewsCategoryRepositoryInterface $newsCategoryRepository
    ) {}

    /**
     * Получить все категории с количеством новостей
     * 
     * @return Collection
     */
    public function getAllCategoriesWithCount(): Collection
    {
        return $this->newsCategoryRepository->getAllWithCount();
    }

    /**
     * Получить категорию по ID
     * 
     * @param int $id ID категории
     * @return NewsCategory|null
     */
    public function getCategoryById(int $id): ?NewsCategory
    {
        return $this->newsCategoryRepository->getCategoryById($id);
    }
}
