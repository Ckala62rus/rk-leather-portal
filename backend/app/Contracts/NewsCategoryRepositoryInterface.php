<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий категорий новостей.
 */
interface NewsCategoryRepositoryInterface extends BaseRepositoryInterface
{
    /** Все категории с количеством новостей в каждой. */
    public function getAllWithCount(): Collection;

    public function getCategoryById(int $id): ?Model;
}
