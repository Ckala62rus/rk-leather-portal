<?php

namespace App\Repositories;

use App\Contracts\RkTubePlaylistRepositoryInterface;
use App\Models\RkTubePlaylist;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий плейлистов RkTube.
 */
class RkTubePlaylistRepository extends BaseRepository implements RkTubePlaylistRepositoryInterface
{
    public function __construct()
    {
        $this->model = new RkTubePlaylist();
    }

    public function getById(int $id): ?Model
    {
        return $this->model->newQuery()->find($id);
    }

    public function getByIdWithVideos(int $id): ?Model
    {
        return $this->model
            ->newQuery()
            ->with(['videos' => fn ($q) => $q->orderByPivot('sort_order')])
            ->find($id);
    }

    public function getByCategory(?int $categoryId, ?string $search = null): Collection
    {
        $query = $this->model
            ->newQuery()
            ->withCount('videos')
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($categoryId !== null) {
            $query->where('category_id', $categoryId);
        }

        if ($search && trim($search) !== '') {
            $term = '%' . trim($search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'ilike', $term)
                    ->orWhere('description', 'ilike', $term);
            });
        }

        return $query->get();
    }

    public function attachVideo(int $playlistId, int $videoId, int $sortOrder = 0): void
    {
        $playlist = $this->getById($playlistId);
        if (!$playlist || $playlist->videos()->where('rk_tube_videos.id', $videoId)->exists()) {
            return;
        }
        $maxOrder = (int) ($playlist->videos()->max('rk_tube_playlist_video.sort_order') ?? 0);
        $playlist->videos()->attach($videoId, [
            'sort_order' => $sortOrder > 0 ? $sortOrder : $maxOrder + 1,
        ]);
    }

    public function detachVideo(int $playlistId, int $videoId): void
    {
        $playlist = $this->getById($playlistId);
        if ($playlist) {
            $playlist->videos()->detach($videoId);
        }
    }

    /**
     * Синхронизирует видео в плейлисте. Массив video ID в нужном порядке.
     */
    public function syncVideos(int $playlistId, array $orderedVideoIds): void
    {
        $playlist = $this->getById($playlistId);
        if (!$playlist) {
            return;
        }
        $sync = [];
        foreach ($orderedVideoIds as $sortOrder => $videoId) {
            $sync[(int) $videoId] = ['sort_order' => (int) $sortOrder];
        }
        $playlist->videos()->sync($sync);
    }
}
