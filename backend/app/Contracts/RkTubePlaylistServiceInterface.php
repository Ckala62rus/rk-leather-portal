<?php

namespace App\Contracts;

use App\DTOs\RkTubePlaylistDTO;
use App\Models\RkTubePlaylist;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;

/**
 * Сервис плейлистов RkTube.
 */
interface RkTubePlaylistServiceInterface
{
    public function getById(int $id): ?RkTubePlaylist;

    public function getByIdWithVideos(int $id): ?RkTubePlaylist;

    public function getByCategory(?int $categoryId, ?string $search = null): Collection;

    public function create(RkTubePlaylistDTO $dto): RkTubePlaylist;

    public function update(int $id, RkTubePlaylistDTO $dto): RkTubePlaylist;

    public function delete(int $id): bool;

    /** Загружает видео в плейлист (создаёт записи видео и привязывает к плейлисту). */
    public function uploadVideos(int $playlistId, array $videoFiles): void;

    /** Обновляет видео в плейлисте (название, описание, превью). */
    public function updateVideo(int $playlistId, int $videoId, ?string $title = null, ?string $description = null, ?UploadedFile $preview = null): void;

    /** Удаляет видео из плейлиста (полностью удаляет запись видео). */
    public function removeVideo(int $playlistId, int $videoId): void;

    public function reorderVideos(int $playlistId, array $orderedVideoIds): void;
}
