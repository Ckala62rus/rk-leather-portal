<?php

namespace App\Http\Controllers\Inertia;

use App\Contracts\PhotoAlbumServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Публичный контроллер фотогалереи.
 */
class GalleryController extends Controller
{
    public function __construct(
        private readonly PhotoAlbumServiceInterface $albumService
    ) {}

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
                'photos_count' => Schema::hasTable('media') ? $a->getMedia('photos')->count() : 0,
                'preview_url' => $previewUrl,
            ];
        })->values()->all();

        return Inertia::render('Gallery/Index', [
            'albums' => $albumsData,
        ]);
    }

    public function show(int $id): Response
    {
        $album = $this->albumService->getById($id);
        if (!$album) {
            abort(404);
        }

        $photos = Schema::hasTable('media')
            ? $album->getMedia('photos')->map(fn ($m) => [
                'id' => $m->id,
                'url' => $m->getUrl(),
                'thumb_url' => $m->getUrl('thumb'),
                'name' => $m->name,
            ])->values()->all()
            : [];

        $previewUrl = null;
        if (Schema::hasTable('media')) {
            $previewUrl = $album->getFirstMediaUrl('preview') ?: $album->getFirstMediaUrl('photos');
        }

        return Inertia::render('Gallery/Show', [
            'album' => [
                'id' => $album->id,
                'name' => $album->name,
                'description' => $album->description,
                'date' => $album->date?->format('Y-m-d'),
                'photos' => $photos,
                'preview_url' => $previewUrl,
            ],
        ]);
    }
}
