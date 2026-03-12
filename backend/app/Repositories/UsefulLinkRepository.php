<?php

namespace App\Repositories;

use App\Contracts\UsefulLinkRepositoryInterface;
use App\Models\UsefulLink;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий полезных ссылок (навигация в шапке).
 */
class UsefulLinkRepository extends BaseRepository implements UsefulLinkRepositoryInterface
{
    public function __construct()
    {
        $this->model = new UsefulLink();
    }

    public function getAllOrdered(): Collection
    {
        return $this->model
            ->newQuery()
            ->orderBy('sort_order')
            ->get();
    }

    public function getActiveOrdered(): Collection
    {
        return $this->model
            ->newQuery()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function createLink(array $data): Model
    {
        return $this->create($data);
    }

    public function updateLink(int $id, array $data): Model
    {
        return $this->update($id, $data);
    }

    public function deleteLink(int $id): bool
    {
        return $this->delete($id);
    }
}
