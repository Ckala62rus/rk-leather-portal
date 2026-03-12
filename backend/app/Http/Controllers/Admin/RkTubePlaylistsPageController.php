<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\RkTubeCategoryServiceInterface;
use App\Contracts\RkTubePlaylistServiceInterface;
use App\DTOs\RkTubePlaylistDTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

/** Админка: CRUD плейлистов RkTube. */
class RkTubePlaylistsPageController extends AdminController
{
    public function __construct(
        private readonly RkTubePlaylistServiceInterface $playlistService,
        private readonly RkTubeCategoryServiceInterface $categoryService
    ) {
        parent::__construct();
    }

    public function index(Request $request): Response
    {
        $categoryId = $request->get('category_id') ? (int) $request->get('category_id') : null;
        $search = $request->get('search');
        $playlists = $this->playlistService->getByCategory($categoryId, $search);

        $playlistsData = $playlists->map(function ($p) {
            $previewUrl = null;
            if (Schema::hasTable('media')) {
                $previewUrl = $p->getFirstMediaUrl('preview');
            }
            return [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'description' => $p->description,
                'category_id' => $p->category_id,
                'category' => $p->category ? ['id' => $p->category->id, 'name' => $p->category->name] : null,
                'sort_order' => $p->sort_order,
                'videos_count' => $p->videos_count ?? $p->videos()->count(),
                'preview_url' => $previewUrl,
            ];
        })->values()->all();

        return Inertia::render('Admin/RkTube/PlaylistsIndex', [
            'playlists' => $playlistsData,
            'categories' => $this->categoryService->getAllOrdered()->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
            ])->values()->all(),
            'filters' => ['category_id' => $categoryId, 'search' => $search],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/RkTube/PlaylistCreate', [
            'categories' => $this->categoryService->getAllOrdered()->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
            ])->values()->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:rk_tube_categories,id'],
            'sort_order' => ['nullable', 'integer'],
            'preview' => ['nullable', 'image', 'max:5120'],
        ]);
        $dto = RkTubePlaylistDTO::fromArray($data, $request->file('preview'));
        $playlist = $this->playlistService->create($dto);
        return redirect()->route('admin.rktube.playlists.edit', $playlist)->with('success', 'Плейлист создан. Добавьте видео.');
    }

    public function edit(int $playlist): Response
    {
        $playlistModel = $this->playlistService->getByIdWithVideos($playlist);
        if (!$playlistModel) {
            abort(404);
        }
        $previewUrl = null;
        if (Schema::hasTable('media')) {
            $previewUrl = $playlistModel->getFirstMediaUrl('preview');
        }
        $videos = $playlistModel->videos->map(function ($v) {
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

        return Inertia::render('Admin/RkTube/PlaylistEdit', [
            'playlist' => [
                'id' => $playlistModel->id,
                'name' => $playlistModel->name,
                'slug' => $playlistModel->slug,
                'description' => $playlistModel->description,
                'category_id' => $playlistModel->category_id,
                'sort_order' => $playlistModel->sort_order,
                'preview_url' => $previewUrl,
                'videos' => $videos,
            ],
            'categories' => $this->categoryService->getAllOrdered()->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
            ])->values()->all(),
        ]);
    }

    public function update(Request $request, int $playlist): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:rk_tube_categories,id'],
            'sort_order' => ['nullable', 'integer'],
            'preview' => ['nullable', 'image', 'max:5120'],
        ]);
        $dto = RkTubePlaylistDTO::fromArray($data, $request->file('preview'));
        $this->playlistService->update($playlist, $dto);
        return redirect()->back()->with('success', 'Плейлист обновлён');
    }

    public function destroy(int $playlist): RedirectResponse
    {
        $this->playlistService->delete($playlist);
        return redirect()->back()->with('success', 'Плейлист удалён');
    }

    public function uploadVideos(Request $request, int $playlist): RedirectResponse
    {
        $request->validate([
            'videos' => ['required', 'array', 'min:1'],
            'videos.*' => ['required', 'file', 'mimes:mp4,webm,ogg,avi,mov', 'max:512000'],
        ], ['videos.required' => 'Выберите хотя бы один видеофайл']);
        $files = $request->file('videos');
        $this->playlistService->uploadVideos($playlist, array_values($files));
        return redirect()->back()->with('success', 'Видео добавлены');
    }

    public function updateVideo(Request $request, int $playlist, int $video): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'preview' => ['nullable', 'image', 'max:5120'],
        ]);
        $this->playlistService->updateVideo(
            $playlist,
            $video,
            $data['title'] ?? null,
            $data['description'] ?? null,
            $request->file('preview')
        );
        return redirect()->back()->with('success', 'Видео обновлено');
    }

    public function removeVideo(int $playlist, int $video): RedirectResponse
    {
        $this->playlistService->removeVideo($playlist, $video);
        return redirect()->back()->with('success', 'Видео удалено');
    }

    public function reorderVideos(Request $request, int $playlist): RedirectResponse
    {
        $data = $request->validate([
            'video_ids' => ['required', 'array'],
            'video_ids.*' => ['integer', 'exists:rk_tube_videos,id'],
        ]);
        $this->playlistService->reorderVideos($playlist, $data['video_ids']);
        return redirect()->back()->with('success', 'Порядок обновлён');
    }
}
