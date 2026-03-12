<?php

namespace App\Repositories;

use App\Contracts\NewsCategoryRepositoryInterface;
use App\Models\NewsCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class NewsCategoryRepository extends BaseRepository implements NewsCategoryRepositoryInterface
{
    public function __construct()
    {
        $this->model = new NewsCategory();
    }

    public function getAllWithCount(): Collection
    {
        return $this->model
            ->newQuery()
            ->withCount('news')
            ->orderBy('name')
            ->get();
    }

    public function getCategoryById(int $id): ?Model
    {
        return $this->getById($id);
    }
}
