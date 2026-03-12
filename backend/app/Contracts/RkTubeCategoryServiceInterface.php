<?php

namespace App\Contracts;

use App\DTOs\RkTubeCategoryDTO;
use App\Models\RkTubeCategory;
use Illuminate\Support\Collection;

/**
 * Сервис категорий видео RkTube.
 */
interface RkTubeCategoryServiceInterface
{
    public function getAllWithCount(): Collection;

    public function getAllOrdered(): Collection;

    public function getById(int $id): ?RkTubeCategory;

    public function create(RkTubeCategoryDTO $dto): RkTubeCategory;

    public function update(int $id, RkTubeCategoryDTO $dto): RkTubeCategory;

    public function delete(int $id): bool;
}
