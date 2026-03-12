<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий фотоальбомов.
 */
interface PhotoAlbumRepositoryInterface
{
    public function getById(int $id): ?Model;

    public function getAllOrdered(): Collection;

    public function create(array $data): Model;

    public function update(int $id, array $data): Model;

    public function delete(int $id): bool;
}
