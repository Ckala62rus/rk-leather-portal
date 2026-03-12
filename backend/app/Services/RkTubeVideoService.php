<?php

namespace App\Services;

use App\Contracts\RkTubeVideoRepositoryInterface;
use App\Contracts\RkTubeVideoServiceInterface;
use App\DTOs\RkTubeVideoDTO;
use App\Models\RkTubeVideo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Сервис видео RkTube.
 */
class RkTubeVideoService implements RkTubeVideoServiceInterface
{
    public function __construct(
        private readonly RkTubeVideoRepositoryInterface $repository
    ) {}

    public function getById(int $id): ?RkTubeVideo
    {
        $video = $this->repository->getById($id);
        return $video?->load('category');
    }

    public function getPaginated(int $perPage, ?int $categoryId = null, ?string $search = null): LengthAwarePaginator
    {
        return $this->repository->getPaginated($perPage, $categoryId, $search);
    }

    public function getForPlaylist(?int $categoryId = null, ?string $search = null): Collection
    {
        return $this->repository->getAllForPlaylist($categoryId, $search);
    }

    public function create(RkTubeVideoDTO $dto): RkTubeVideo
    {
        $video = $this->repository->create($dto->toArray());

        if ($dto->videoFile) {
            $video->clearMediaCollection('video');
            $video->addMedia($dto->videoFile)->toMediaCollection('video');
        }
        if ($dto->preview) {
            $video->clearMediaCollection('preview');
            $video->addMedia($dto->preview)->toMediaCollection('preview');
        }

        return $video;
    }

    public function update(int $id, RkTubeVideoDTO $dto): RkTubeVideo
    {
        $video = $this->repository->getById($id);
        $this->repository->update($id, $dto->toArray());

        if ($dto->videoFile) {
            $video->clearMediaCollection('video');
            $video->addMedia($dto->videoFile)->toMediaCollection('video');
        }
        if ($dto->preview) {
            $video->clearMediaCollection('preview');
            $video->addMedia($dto->preview)->toMediaCollection('preview');
        }

        return $this->repository->getById($id);
    }

    public function delete(int $id): bool
    {
        $video = $this->repository->getById($id);
        if ($video) {
            $video->clearMediaCollection('video');
            $video->clearMediaCollection('preview');
        }
        return $this->repository->delete($id);
    }
}
