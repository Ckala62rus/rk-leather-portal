<?php

namespace App\Contracts;

use App\DTOs\PhotoAlbumDTO;
use App\Models\PhotoAlbum;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;

/**
 * Сервис фотоальбомов.
 */
interface PhotoAlbumServiceInterface
{
    public function getById(int $id): ?PhotoAlbum;

    public function getAllOrdered(): Collection;

    public function create(PhotoAlbumDTO $dto): PhotoAlbum;

    public function update(int $id, PhotoAlbumDTO $dto): PhotoAlbum;

    public function delete(int $id): bool;

    /** Загрузить фото в альбом. */
    public function uploadPhotos(int $albumId, array $files): void;

    /** Удалить фото из альбома. */
    public function removePhoto(int $albumId, int $mediaId): void;

    /** Изменить порядок фото. */
    public function reorderPhotos(int $albumId, array $orderedMediaIds): void;
}
