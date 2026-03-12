<?php

namespace App\Services;

use App\Contracts\PhotoAlbumRepositoryInterface;
use App\Contracts\PhotoAlbumServiceInterface;
use App\DTOs\PhotoAlbumDTO;
use App\Models\PhotoAlbum;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Сервис фотоальбомов.
 */
class PhotoAlbumService implements PhotoAlbumServiceInterface
{
    public function __construct(
        private readonly PhotoAlbumRepositoryInterface $repository
    ) {}

    public function getById(int $id): ?PhotoAlbum
    {
        $model = $this->repository->getById($id);
        return $model instanceof PhotoAlbum ? $model : null;
    }

    public function getAllOrdered(): Collection
    {
        return $this->repository->getAllOrdered();
    }

    public function create(PhotoAlbumDTO $dto): PhotoAlbum
    {
        $data = $dto->toArray();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        /** @var PhotoAlbum $album */
        $album = $this->repository->create($data);
        if ($dto->preview) {
            $album->addMedia($dto->preview)->toMediaCollection('preview');
        }
        return $album;
    }

    public function update(int $id, PhotoAlbumDTO $dto): PhotoAlbum
    {
        $data = $dto->toArray();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $album = $this->repository->getById($id);
        $this->repository->update($id, $data);
        if ($dto->preview && $album instanceof PhotoAlbum) {
            $album->clearMediaCollection('preview');
            $album->addMedia($dto->preview)->toMediaCollection('preview');
        }
        return $this->repository->getById($id);
    }

    public function delete(int $id): bool
    {
        $album = $this->repository->getById($id);
        if ($album instanceof PhotoAlbum) {
            $album->clearMediaCollection('preview');
            $album->clearMediaCollection('photos');
        }
        return $this->repository->delete($id);
    }

    public function uploadPhotos(int $albumId, array $files): void
    {
        $album = $this->getById($albumId);
        if (!$album) {
            return;
        }
        foreach ($files as $file) {
            if ($file instanceof UploadedFile && str_starts_with($file->getMimeType() ?? '', 'image/')) {
                $album->addMedia($file)->toMediaCollection('photos');
            }
        }
    }

    public function removePhoto(int $albumId, int $mediaId): void
    {
        $album = $this->getById($albumId);
        if (!$album) {
            return;
        }
        $media = $album->getMedia('photos')->firstWhere('id', $mediaId);
        if ($media) {
            $media->delete();
        }
    }

    public function reorderPhotos(int $albumId, array $orderedMediaIds): void
    {
        if (empty($orderedMediaIds)) {
            return;
        }
        \Spatie\MediaLibrary\MediaCollections\Models\Media::setNewOrder(
            array_map('intval', array_filter($orderedMediaIds))
        );
    }
}
