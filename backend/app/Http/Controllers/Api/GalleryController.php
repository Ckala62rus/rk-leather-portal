<?php

namespace App\Http\Controllers\Api;

use App\Contracts\PhotoAlbumServiceInterface;
use App\Http\Controllers\BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;

/**
 * API контроллер фотогалереи
 *
 * @OA\Tag(
 *     name="Gallery",
 *     description="Фотогалерея — альбомы и фото"
 * )
 */
class GalleryController extends BaseController
{
    public function __construct(
        private readonly PhotoAlbumServiceInterface $albumService
    ) {}

    /**
     * @OA\Get(
     *     path="/api/v1/gallery",
     *     summary="Список альбомов фотогалереи",
     *     tags={"Gallery"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Список альбомов")
     * )
     */
    public function index(): JsonResponse
    {
        $albums = $this->albumService->getAllOrdered();
        $data = $albums->map(function ($a) {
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

        return $this->success($data);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/gallery/{id}",
     *     summary="Альбом по ID с фотографиями",
     *     tags={"Gallery"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Альбом с фото"),
     *     @OA\Response(response=404, description="Не найден")
     * )
     */
    public function show(int $id): JsonResponse
    {
        $album = $this->albumService->getById($id);
        if (!$album) {
            return $this->error('Альбом не найден', [], 404);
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

        return $this->success([
            'id' => $album->id,
            'name' => $album->name,
            'description' => $album->description,
            'date' => $album->date?->format('Y-m-d'),
            'preview_url' => $previewUrl,
            'photos' => $photos,
        ]);
    }
}
