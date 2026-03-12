<?php

namespace App\Http\Controllers\Inertia;

use App\Contracts\RkTubeCategoryServiceInterface;
use App\Contracts\RkTubePlaylistServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Контроллер публичной страницы RkTube.
 */
class RkTubeController extends Controller
{
    public function __construct(
        private readonly RkTubePlaylistServiceInterface $playlistService,
        private readonly RkTubeCategoryServiceInterface $categoryService
    ) {}

    /**
     * Список плейлистов по категории (с превью, описанием).
     */
    public function index(Request $request): Response
    {
        $categoryId = $request->get('category_id') ? (int) $request->get('category_id') : null;
        $search = $request->get('search');

        $playlists = $this->playlistService->getByCategory($categoryId, $search);
        $categories = $this->categoryService->getAllOrdered();
        $hasMedia = Schema::hasTable('media');

        $playlistsData = $playlists->map(function ($p) use ($hasMedia) {
            $previewUrl = $hasMedia ? $p->getFirstMediaUrl('preview') : null;
            return [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'description' => $p->description,
                'category_id' => $p->category_id,
                'category' => $p->category ? ['id' => $p->category->id, 'name' => $p->category->name] : null,
                'videos_count' => $p->videos_count ?? $p->videos()->count(),
                'preview_url' => $previewUrl,
            ];
        })->values()->all();

        $allPlaylists = $this->playlistService->getByCategory(null, null);
        $categoryPlaylistCounts = $allPlaylists->groupBy('category_id')->map->count();
        $totalPlaylists = $allPlaylists->count();
        $categoriesData = $categories->map(function ($c) use ($categoryPlaylistCounts) {
            return [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'playlists_count' => $categoryPlaylistCounts->get($c->id, 0),
            ];
        })->values()->all();

        $selectedCategory = $categoryId
            ? $categories->firstWhere('id', $categoryId)
            : null;

        return Inertia::render('RkTube/Index', [
            'playlists' => $playlistsData,
            'categories' => $categoriesData,
            'totalPlaylists' => $totalPlaylists,
            'selectedCategory' => $selectedCategory ? [
                'id' => $selectedCategory->id,
                'name' => $selectedCategory->name,
            ] : null,
            'search' => $search,
        ]);
    }

    /**
     * Страница плейлиста с плеером и списком видео.
     */
    public function playlist(Request $request, int $playlist): Response
    {
        $playlistModel = $this->playlistService->getByIdWithVideos($playlist);
        if (!$playlistModel) {
            abort(404);
        }
        $hasMedia = Schema::hasTable('media');
        $videos = $playlistModel->videos->map(function ($video) use ($hasMedia) {
            $media = $hasMedia ? $video->getFirstMedia('video') : null;
            $url = $media?->getUrl();
            $previewUrl = $hasMedia ? $video->getFirstMediaUrl('preview') : null;
            return [
                'id' => $video->id,
                'title' => $video->title,
                'description' => $video->description,
                'video_url' => $url,
                'preview_url' => $previewUrl,
                'sources' => $url ? [['src' => $url, 'type' => $media->mime_type ?? 'video/mp4']] : [],
            ];
        })->filter(fn ($v) => !empty($v['video_url']))->values()->all();

        $previewUrl = $hasMedia ? $playlistModel->getFirstMediaUrl('preview') : null;

        return Inertia::render('RkTube/PlaylistShow', [
            'playlist' => [
                'id' => $playlistModel->id,
                'name' => $playlistModel->name,
                'description' => $playlistModel->description,
                'preview_url' => $previewUrl,
                'videos' => $videos,
            ],
        ]);
    }
}
