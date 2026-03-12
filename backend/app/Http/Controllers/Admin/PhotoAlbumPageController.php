<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\PhotoAlbumServiceInterface;
use App\DTOs\PhotoAlbumDTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Админка: CRUD фотоальбомов.
 */
class PhotoAlbumPageController extends AdminController
{
    public function __construct(
        private readonly PhotoAlbumServiceInterface $albumService
    ) {
        parent::__construct();
    }

    public function index(): Response
    {
        $albums = $this->albumService->getAllOrdered();
        $albumsData = $albums->map(function ($a) {
            $previewUrl = null;
            if (Schema::hasTable('media')) {
                $previewUrl = $a->getFirstMediaUrl('preview') ?: $a->getFirstMediaUrl('photos');
            }
            return [
                'id' => $a->id,
                'name' => $a->name,
                'slug' => $a->slug,
                'description' => $a->description,
                'date' => $a->date?->format('Y-m-d'),
                'sort_order' => $a->sort_order,
                'photos_count' => Schema::hasTable('media') ? $a->getMedia('photos')->count() : 0,
                'preview_url' => $previewUrl,
            ];
        })->values()->all();

        return Inertia::render('Admin/Gallery/AlbumsIndex', [
            'albums' => $albumsData,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Gallery/AlbumCreate');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer'],
            'preview' => ['nullable', 'image', 'max:5120'],
        ]);
        $dto = PhotoAlbumDTO::fromArray($data, $request->file('preview'));
        $album = $this->albumService->create($dto);
        return redirect()->route('admin.gallery.edit', $album)->with('success', 'Альбом создан. Добавьте фото.');
    }

    public function edit(int $album): Response
    {
        $albumModel = $this->albumService->getById($album);
        if (!$albumModel) {
            abort(404);
        }
        $previewUrl = null;
        if (Schema::hasTable('media')) {
            $previewUrl = $albumModel->getFirstMediaUrl('preview') ?: $albumModel->getFirstMediaUrl('photos');
        }
        $photos = Schema::hasTable('media')
            ? $albumModel->getMedia('photos')->map(fn ($m) => [
                'id' => $m->id,
                'url' => $m->getUrl(),
                'thumb_url' => $m->getUrl('thumb'),
                'name' => $m->name,
            ])->values()->all()
            : [];

        return Inertia::render('Admin/Gallery/AlbumEdit', [
            'album' => [
                'id' => $albumModel->id,
                'name' => $albumModel->name,
                'slug' => $albumModel->slug,
                'description' => $albumModel->description,
                'date' => $albumModel->date?->format('Y-m-d'),
                'sort_order' => $albumModel->sort_order,
                'preview_url' => $previewUrl,
                'photos' => $photos,
            ],
        ]);
    }

    public function update(Request $request, int $album): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer'],
            'preview' => ['nullable', 'image', 'max:5120'],
            'remove_preview' => ['nullable', 'boolean'],
        ]);
        $albumModel = $this->albumService->getById($album);
        if ($albumModel && $request->boolean('remove_preview') && !$request->hasFile('preview')) {
            $albumModel->clearMediaCollection('preview');
        }
        $dto = PhotoAlbumDTO::fromArray($data, $request->file('preview'));
        $this->albumService->update($album, $dto);
        return redirect()->back()->with('success', 'Альбом обновлён');
    }

    public function destroy(int $album): RedirectResponse
    {
        $this->albumService->delete($album);
        return redirect()->route('admin.gallery.index')->with('success', 'Альбом удалён');
    }

    public function uploadPhotos(Request $request, int $album): RedirectResponse
    {
        $request->validate([
            'photos' => ['required', 'array'],
            'photos.*' => ['image', 'max:10240'],
        ]);
        $this->albumService->uploadPhotos($album, $request->file('photos', []));
        return redirect()->back()->with('success', 'Фото добавлены');
    }

    public function removePhoto(int $album, int $photo): RedirectResponse
    {
        $this->albumService->removePhoto($album, $photo);
        return redirect()->back()->with('success', 'Фото удалено');
    }

    public function reorderPhotos(Request $request, int $album): RedirectResponse
    {
        $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);
        $this->albumService->reorderPhotos($album, $request->input('order', []));
        return redirect()->back()->with('success', 'Порядок фото обновлён');
    }
}
