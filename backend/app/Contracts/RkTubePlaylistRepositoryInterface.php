<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий плейлистов RkTube.
 */
interface RkTubePlaylistRepositoryInterface
{
    public function getById(int $id): ?Model;

    public function getByIdWithVideos(int $id): ?Model;

    public function getByCategory(?int $categoryId, ?string $search = null): Collection;

    public function create(array $data): Model;

    public function update(int $id, array $data): Model;

    public function delete(int $id): bool;

    public function attachVideo(int $playlistId, int $videoId, int $sortOrder = 0): void;

    public function detachVideo(int $playlistId, int $videoId): void;

    public function syncVideos(int $playlistId, array $videoIdsWithOrder): void;
}
