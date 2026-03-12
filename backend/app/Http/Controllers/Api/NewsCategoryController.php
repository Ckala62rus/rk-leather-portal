<?php

namespace App\Http\Controllers\Api;

use App\Contracts\NewsCategoryServiceInterface;
use App\Http\Controllers\BaseController;
use Illuminate\Http\JsonResponse;

/**
 * API контроллер категорий новостей
 *
 * @OA\Tag(
 *     name="News Categories",
 *     description="Категории новостей"
 * )
 */
class NewsCategoryController extends BaseController
{
    public function __construct(
        private readonly NewsCategoryServiceInterface $categoryService
    ) {}

    /**
     * @OA\Get(
     *     path="/api/v1/news-categories",
     *     summary="Список категорий новостей",
     *     tags={"News Categories"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Категории с количеством новостей")
     * )
     */
    public function index(): JsonResponse
    {
        $categories = $this->categoryService->getAllCategoriesWithCount();
        $data = $categories->map(fn ($c) => [
            'id' => $c->id,
            'name' => $c->name,
            'news_count' => $c->news_count ?? 0,
        ])->values()->all();

        return $this->success($data);
    }
}
