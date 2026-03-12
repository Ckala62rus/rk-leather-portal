<?php

namespace App\Http\Controllers\Api;

use App\Contracts\RkTubeCategoryServiceInterface;
use App\Contracts\RkTubePlaylistServiceInterface;
use App\Http\Controllers\BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;

/**
 * API контроллер RkTube — категории и плейлисты видео
 *
 * @OA\Tag(
 *     name="RkTube",
 *     description="Корпоративное видео — категории и плейлисты"
 * )
 */
class RkTubeController extends BaseController
{
    public function __construct(
        private readonly RkTubeCategoryServiceInterface $categoryService,
        private readonly RkTubePlaylistServiceInterface $playlistService
    ) {}

    /**
     * @OA\Get(
     *     path="/api/v1/rktube/categories",
     *     summary="Список категорий RkTube",
     *     tags={"RkTube"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Категории с количеством плейлистов")
     * )
     */
    public function categories(): JsonResponse
    {
        $categories = $this->categoryService->getAllOrdered();
        $data = $categories->map(fn ($c) => [
            'id' => $c->id,
            'name' => $c->name,
            'slug' => $c->slug,
            'playlists_count' => $c->playlists()->count(),
        ])->values()->all();

        return $this->success($data);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/rktube/playlists",
     *     summary="Список плейлистов RkTube",
     *     tags={"RkTube"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="category_id", in="query", description="Фильтр по категории", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="search", in="query", description="Поиск по названию/описанию", @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Плейлисты с превью и количеством видео")
     * )
     */
    public function playlists(\Illuminate\Http\Request $request): JsonResponse
    {
        $categoryId = $request->get('category_id') ? (int) $request->get('category_id') : null;
        $search = $request->get('search');
        $playlists = $this->playlistService->getByCategory($categoryId, $search);

        $data = $playlists->map(function ($p) {
            $previewUrl = Schema::hasTable('media') ? $p->getFirstMediaUrl('preview') : null;
            return [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'description' => $p->description,
                'category_id' => $p->category_id,
                'category' => $p->category ? ['id' => $p->category->id, 'name' => $p->category->name] : null,
                'videos_count' => $p->videos()->count(),
                'preview_url' => $previewUrl,
            ];
        })->values()->all();

        return $this->success($data);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/rktube/playlists/{id}",
     *     summary="Плейлист по ID с видео",
     *     tags={"RkTube"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Плейлист с видео"),
     *     @OA\Response(response=404, description="Не найден")
     * )
     */
    public function playlist(int $id): JsonResponse
    {
        $playlist = $this->playlistService->getByIdWithVideos($id);
        if (!$playlist) {
            return $this->error('Плейлист не найден', [], 404);
        }

        $videos = $playlist->videos->map(function ($v) {
            $videoUrl = null;
            $previewUrl = null;
            if (Schema::hasTable('media')) {
                $media = $v->getFirstMedia('video');
                $videoUrl = $media?->getUrl();
                $previewUrl = $v->getFirstMediaUrl('preview');
            }
            return [
                'id' => $v->id,
                'title' => $v->title,
                'description' => $v->description,
                'video_url' => $videoUrl,
                'preview_url' => $previewUrl,
            ];
        })->values()->all();

        $previewUrl = Schema::hasTable('media') ? $playlist->getFirstMediaUrl('preview') : null;

        return $this->success([
            'id' => $playlist->id,
            'name' => $playlist->name,
            'slug' => $playlist->slug,
            'description' => $playlist->description,
            'category' => $playlist->category ? ['id' => $playlist->category->id, 'name' => $playlist->category->name] : null,
            'preview_url' => $previewUrl,
            'videos' => $videos,
        ]);
    }
}
