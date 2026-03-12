<?php

namespace App\Repositories;

use App\Contracts\PhotoAlbumRepositoryInterface;
use App\Models\PhotoAlbum;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий фотоальбомов.
 */
class PhotoAlbumRepository extends BaseRepository implements PhotoAlbumRepositoryInterface
{
    public function __construct()
    {
        $this->model = new PhotoAlbum();
    }

    public function getById(int $id): ?Model
    {
        return $this->model->newQuery()->find($id);
    }

    public function getAllOrdered(): Collection
    {
        return $this->model
            ->newQuery()
            ->orderBy('sort_order')
            ->orderByDesc('date')
            ->orderBy('name')
            ->get();
    }
}
