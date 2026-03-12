<?php

namespace App\Repositories;

use App\Contracts\RkTubeCategoryRepositoryInterface;
use App\Models\RkTubeCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий категорий видео RkTube.
 */
class RkTubeCategoryRepository extends BaseRepository implements RkTubeCategoryRepositoryInterface
{
    public function __construct()
    {
        $this->model = new RkTubeCategory();
    }

    public function getAllWithCount(): Collection
    {
        return $this->model
            ->newQuery()
            ->withCount('videos')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function getAllOrdered(): Collection
    {
        return $this->model
            ->newQuery()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function getById(int $id): ?Model
    {
        return $this->model->newQuery()->find($id);
    }
}
