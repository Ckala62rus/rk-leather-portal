<?php

namespace App\Http\Controllers\Api;

use App\Contracts\UsefulLinkServiceInterface;
use App\Http\Controllers\BaseController;
use Illuminate\Http\JsonResponse;

/**
 * API контроллер полезных ссылок
 *
 * @OA\Tag(
 *     name="Useful Links",
 *     description="Полезные ресурсы и ссылки"
 * )
 */
class UsefulLinkController extends BaseController
{
    public function __construct(
        private readonly UsefulLinkServiceInterface $linkService
    ) {}

    /**
     * @OA\Get(
     *     path="/api/v1/useful-links",
     *     summary="Список полезных ссылок",
     *     tags={"Useful Links"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Список ссылок")
     * )
     */
    public function index(): JsonResponse
    {
        $links = $this->linkService->getAllOrdered();
        $data = $links->map(fn ($l) => [
            'id' => $l->id,
            'title' => $l->title,
            'url' => $l->url,
            'sort_order' => $l->sort_order,
        ])->values()->all();

        return $this->success($data);
    }
}
