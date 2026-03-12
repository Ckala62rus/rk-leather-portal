<?php

namespace App\Repositories;

use App\Contracts\RkTubeVideoRepositoryInterface;
use App\Models\RkTubeVideo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий видео RkTube.
 */
class RkTubeVideoRepository extends BaseRepository implements RkTubeVideoRepositoryInterface
{
    public function __construct()
    {
        $this->model = new RkTubeVideo();
    }

    public function getPaginated(int $perPage, ?int $categoryId = null, ?string $search = null): LengthAwarePaginator
    {
        return $this->baseQuery($categoryId, $search)->paginate($perPage);
    }

    public function getAllForPlaylist(?int $categoryId = null, ?string $search = null): Collection
    {
        return $this->baseQuery($categoryId, $search)->get();
    }

    private function baseQuery(?int $categoryId, ?string $search): Builder
    {
        $query = $this->model
            ->newQuery()
            ->with('category')
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($search && trim($search) !== '') {
            $term = '%' . trim($search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'ilike', $term)
                    ->orWhere('description', 'ilike', $term);
            });
        }

        return $query;
    }
}
