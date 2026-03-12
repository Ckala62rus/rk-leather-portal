<?php

namespace App\Services;

use App\Contracts\RkTubeCategoryRepositoryInterface;
use App\Contracts\RkTubeCategoryServiceInterface;
use App\DTOs\RkTubeCategoryDTO;
use App\Models\RkTubeCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Сервис категорий видео RkTube.
 */
class RkTubeCategoryService implements RkTubeCategoryServiceInterface
{
    public function __construct(
        private readonly RkTubeCategoryRepositoryInterface $repository
    ) {}

    public function getAllWithCount(): Collection
    {
        return $this->repository->getAllWithCount();
    }

    public function getAllOrdered(): Collection
    {
        return $this->repository->getAllOrdered();
    }

    public function getById(int $id): ?RkTubeCategory
    {
        return $this->repository->getById($id);
    }

    public function create(RkTubeCategoryDTO $dto): RkTubeCategory
    {
        $data = $dto->toArray();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        return $this->repository->create($data);
    }

    public function update(int $id, RkTubeCategoryDTO $dto): RkTubeCategory
    {
        $data = $dto->toArray();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
