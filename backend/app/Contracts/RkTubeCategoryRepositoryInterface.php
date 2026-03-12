<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий категорий видео RkTube.
 */
interface RkTubeCategoryRepositoryInterface
{
    public function getAllWithCount(): Collection;

    public function getAllOrdered(): Collection;

    public function getById(int $id): ?Model;

    public function create(array $data): Model;

    public function update(int $id, array $data): Model;

    public function delete(int $id): bool;
}
