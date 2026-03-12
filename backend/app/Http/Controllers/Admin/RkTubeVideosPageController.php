<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\RkTubeCategoryServiceInterface;
use App\Contracts\RkTubeVideoServiceInterface;
use App\DTOs\RkTubeVideoDTO;
use App\Models\RkTubeVideo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

/** Админка: CRUD видео RkTube. */
class RkTubeVideosPageController extends AdminController
{
    public function __construct(
        private readonly RkTubeVideoServiceInterface $videoService,
        private readonly RkTubeCategoryServiceInterface $categoryService
    ) {
        parent::__construct();
    }

    public function index(Request $request): Response
    {
        $search = $request->get('search');
        $categoryId = $request->get('category_id') ? (int) $request->get('category_id') : null;
        $videos = $this->videoService->getPaginated(15, $categoryId, $search);
        $categories = $this->categoryService->getAllOrdered();

        $videosData = $videos->through(function (RkTubeVideo $v) {
            $media = Schema::hasTable('media') ? $v->getFirstMedia('video') : null;
            return [
                'id' => $v->id,
                'title' => $v->title,
                'description' => $v->description,
                'category_id' => $v->category_id,
                'category' => $v->category ? ['id' => $v->category->id, 'name' => $v->category->name] : null,
                'sort_order' => $v->sort_order,
                'video_url' => $media?->getUrl(),
                'created_at' => $v->created_at?->toIso8601String(),
            ];
        });

        return Inertia::render('Admin/RkTube/VideosIndex', [
            'videos' => $videosData,
            'categories' => $categories->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'slug' => $c->slug]),
            'filters' => ['search' => $search, 'category_id' => $categoryId],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/RkTube/VideoCreate', [
            'categories' => $this->categoryService->getAllOrdered()->map(fn ($c) => ['id' => $c->id, 'name' => $c->name]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:rk_tube_categories,id'],
            'sort_order' => ['nullable', 'integer'],
            'video' => ['required', 'file', 'mimes:mp4,webm,ogg,avi,mov', 'max:512000'],
            'preview' => ['nullable', 'image', 'max:5120'],
        ]);

        $dto = RkTubeVideoDTO::fromArray($data, $request->file('video'), $request->file('preview'));
        $this->videoService->create($dto);

        return redirect()->route('admin.rktube.videos.index')->with('success', 'Видео добавлено');
    }

    public function edit(int $video): Response
    {
        $videoModel = RkTubeVideo::query()->findOrFail($video);
        $videoModel->load('category');
        $media = Schema::hasTable('media') ? $videoModel->getFirstMedia('video') : null;

        $previewUrl = Schema::hasTable('media') ? $videoModel->getFirstMediaUrl('preview') : null;

        return Inertia::render('Admin/RkTube/VideoEdit', [
            'video' => [
                'id' => $videoModel->id,
                'title' => $videoModel->title,
                'description' => $videoModel->description,
                'category_id' => $videoModel->category_id,
                'sort_order' => $videoModel->sort_order,
                'video_url' => $media?->getUrl(),
                'preview_url' => $previewUrl,
            ],
            'categories' => $this->categoryService->getAllOrdered()->map(fn ($c) => ['id' => $c->id, 'name' => $c->name]),
        ]);
    }

    public function update(Request $request, int $video): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:rk_tube_categories,id'],
            'sort_order' => ['nullable', 'integer'],
            'video' => ['nullable', 'file', 'mimes:mp4,webm,ogg,avi,mov', 'max:512000'],
            'preview' => ['nullable', 'image', 'max:5120'],
        ]);

        $dto = RkTubeVideoDTO::fromArray($data, $request->file('video'), $request->file('preview'));
        $this->videoService->update($video, $dto);

        return redirect()->route('admin.rktube.videos.index')->with('success', 'Видео обновлено');
    }

    public function destroy(int $video): RedirectResponse
    {
        $this->videoService->delete($video);
        return redirect()->back()->with('success', 'Видео удалено');
    }
}
