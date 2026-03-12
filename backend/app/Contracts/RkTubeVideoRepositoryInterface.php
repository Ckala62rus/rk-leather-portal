<?php

namespace App\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий видео RkTube.
 */
interface RkTubeVideoRepositoryInterface
{
    public function getById(int $id): ?Model;

    public function getPaginated(int $perPage, ?int $categoryId = null, ?string $search = null): LengthAwarePaginator;

    public function getAllForPlaylist(?int $categoryId = null, ?string $search = null): Collection;

    public function create(array $data): Model;

    public function update(int $id, array $data): Model;

    public function delete(int $id): bool;
}
