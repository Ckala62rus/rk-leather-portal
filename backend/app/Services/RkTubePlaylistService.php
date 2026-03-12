<?php

namespace App\Services;

use App\Contracts\RkTubePlaylistRepositoryInterface;
use App\Contracts\RkTubePlaylistServiceInterface;
use App\Contracts\RkTubeVideoServiceInterface;
use App\DTOs\RkTubePlaylistDTO;
use App\DTOs\RkTubeVideoDTO;
use App\Models\RkTubePlaylist;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Сервис плейлистов RkTube.
 */
class RkTubePlaylistService implements RkTubePlaylistServiceInterface
{
    public function __construct(
        private readonly RkTubePlaylistRepositoryInterface $repository,
        private readonly RkTubeVideoServiceInterface $videoService
    ) {}

    public function getById(int $id): ?RkTubePlaylist
    {
        $model = $this->repository->getById($id);
        return $model instanceof RkTubePlaylist ? $model : null;
    }

    public function getByIdWithVideos(int $id): ?RkTubePlaylist
    {
        $model = $this->repository->getByIdWithVideos($id);
        return $model instanceof RkTubePlaylist ? $model : null;
    }

    public function getByCategory(?int $categoryId, ?string $search = null): Collection
    {
        return $this->repository->getByCategory($categoryId, $search);
    }

    public function create(RkTubePlaylistDTO $dto): RkTubePlaylist
    {
        $data = $dto->toArray();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        /** @var RkTubePlaylist $playlist */
        $playlist = $this->repository->create($data);
        if ($dto->preview) {
            $playlist->addMedia($dto->preview)->toMediaCollection('preview');
        }
        return $playlist;
    }

    public function update(int $id, RkTubePlaylistDTO $dto): RkTubePlaylist
    {
        $data = $dto->toArray();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $playlist = $this->repository->getById($id);
        $this->repository->update($id, $data);
        if ($dto->preview && $playlist) {
            $playlist->clearMediaCollection('preview');
            $playlist->addMedia($dto->preview)->toMediaCollection('preview');
        }
        return $this->repository->getById($id);
    }

    public function delete(int $id): bool
    {
        $playlist = $this->repository->getById($id);
        if (!$playlist instanceof RkTubePlaylist) {
            return false;
        }
        foreach ($playlist->videos as $video) {
            $this->videoService->delete($video->id);
        }
        $playlist->clearMediaCollection('preview');
        return $this->repository->delete($id);
    }

    public function uploadVideos(int $playlistId, array $videoFiles): void
    {
        $playlist = $this->repository->getById($playlistId);
        if (!$playlist instanceof RkTubePlaylist) {
            return;
        }
        $maxOrder = (int) (\Illuminate\Support\Facades\DB::table('rk_tube_playlist_video')
            ->where('playlist_id', $playlistId)
            ->max('sort_order') ?? -1);
        $categoryId = $playlist->category_id;
        foreach ($videoFiles as $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }
            $title = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $dto = new RkTubeVideoDTO(title: $title, videoFile: $file, categoryId: $categoryId);
            $video = $this->videoService->create($dto);
            $this->repository->attachVideo($playlistId, $video->id, ++$maxOrder);
        }
    }

    public function updateVideo(int $playlistId, int $videoId, ?string $title = null, ?string $description = null, ?UploadedFile $preview = null): void
    {
        $playlist = $this->repository->getById($playlistId);
        if (!$playlist instanceof RkTubePlaylist || !$playlist->videos->contains('id', $videoId)) {
            return;
        }
        $video = $this->videoService->getById($videoId);
        if (!$video) {
            return;
        }
        $data = [
            'title' => $title ?? $video->title,
            'description' => $description ?? $video->description,
        ];
        $dto = RkTubeVideoDTO::fromArray($data, null, $preview);
        $this->videoService->update($videoId, $dto);
    }

    public function removeVideo(int $playlistId, int $videoId): void
    {
        $playlist = $this->repository->getById($playlistId);
        if (!$playlist instanceof RkTubePlaylist || !$playlist->videos->contains('id', $videoId)) {
            return;
        }
        $this->repository->detachVideo($playlistId, $videoId);
        $this->videoService->delete($videoId);
    }

    public function reorderVideos(int $playlistId, array $orderedVideoIds): void
    {
        $this->repository->syncVideos($playlistId, $orderedVideoIds);
    }
}
