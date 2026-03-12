<?php

namespace App\Contracts;

use App\DTOs\RkTubeVideoDTO;
use App\Models\RkTubeVideo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Сервис видео RkTube.
 */
interface RkTubeVideoServiceInterface
{
    public function getById(int $id): ?RkTubeVideo;

    public function getPaginated(int $perPage, ?int $categoryId = null, ?string $search = null): LengthAwarePaginator;

    public function getForPlaylist(?int $categoryId = null, ?string $search = null): Collection;

    public function create(RkTubeVideoDTO $dto): RkTubeVideo;

    public function update(int $id, RkTubeVideoDTO $dto): RkTubeVideo;

    public function delete(int $id): bool;
}
