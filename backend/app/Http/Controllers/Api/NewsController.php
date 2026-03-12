<?php

namespace App\Http\Controllers\Api;

use App\DTOs\NewsDTO;
use App\Http\Controllers\BaseController;
use App\Http\Requests\News\StoreNewsRequest;
use App\Http\Requests\News\UpdateNewsRequest;
use App\Contracts\NewsServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Контроллер API для работы с новостями
 * 
 * @OA\Tag(
 *     name="News",
 *     description="Операции с новостями"
 * )
 */
class NewsController extends BaseController
{
    /**
     * @param NewsService $newsService Сервис для работы с новостями
     */
    public function __construct(
        private readonly NewsServiceInterface $newsService
    ) {}

    /**
     * Получить список всех новостей
     * 
     * @OA\Get(
     *     path="/api/v1/news",
     *     summary="Получить список новостей",
     *     tags={"News"},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Номер страницы",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         description="Количество новостей на странице",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="category_id",
     *         in="query",
     *         description="ID категории для фильтрации",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Список новостей",
     *         @OA\JsonContent()
     *     )
     * )
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $limit = $request->get('limit', 10);
            $categoryId = $request->get('category_id');
            
            $news = $this->newsService->getAllNews($limit, $categoryId);
            
            return $this->success([
                'news' => $news->items(),
                'pagination' => [
                    'current_page' => $news->currentPage(),
                    'last_page' => $news->lastPage(),
                    'per_page' => $news->perPage(),
                    'total' => $news->total(),
                ]
            ], 'Новости успешно получены');
        } catch (\Exception $e) {
            return $this->error('Ошибка при получении новостей: ' . $e->getMessage());
        }
    }

    /**
     * Получить новость по ID
     * 
     * @OA\Get(
     *     path="/api/v1/news/{id}",
     *     summary="Получить новость по ID",
     *     tags={"News"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Новость найдена"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Новость не найдена"
     *     )
     * )
     * 
     * @param int $id ID новости
     * @param Request $request
     * @return JsonResponse
     */
    public function show(int $id, Request $request): JsonResponse
    {
        try {
            $news = $this->newsService->getNewsById($id);
            
            if (!$news) {
                return $this->error('Новость не найдена', [], Response::HTTP_NOT_FOUND);
            }
            
            // Увеличиваем счетчик просмотров
            $ip = $request->ip();
            $this->newsService->incrementViews($id, $ip);
            
            // Проверяем, является ли новость новой
            $isNew = $this->newsService->isNew($id);
            
            return $this->success([
                'news' => $news,
                'is_new' => $isNew,
            ], 'Новость успешно получена');
        } catch (\Exception $e) {
            return $this->error('Ошибка при получении новости: ' . $e->getMessage());
        }
    }

    /**
     * Создать новую новость
     * 
     * @OA\Post(
     *     path="/api/v1/news",
     *     summary="Создать новость",
     *     tags={"News"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title", "content"},
     *             @OA\Property(property="title", type="string", example="Заголовок новости"),
     *             @OA\Property(property="content", type="string", example="Содержание новости"),
     *             @OA\Property(property="category_id", type="integer", example=1),
     *             @OA\Property(property="is_published", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Новость успешно создана"
     *     )
     * )
     * 
     * @param StoreNewsRequest $request
     * @return JsonResponse
     */
    public function store(StoreNewsRequest $request): JsonResponse
    {
        try {
            $dto = NewsDTO::fromArray($request->validated());
            $news = $this->newsService->createNews($dto);
            
            return $this->success(
                ['news' => $news],
                'Новость успешно создана',
                Response::HTTP_CREATED
            );
        } catch (\Exception $e) {
            return $this->error('Ошибка при создании новости: ' . $e->getMessage());
        }
    }

    /**
     * Обновить новость
     * 
     * @OA\Put(
     *     path="/api/v1/news/{id}",
     *     summary="Обновить новость",
     *     tags={"News"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Новость успешно обновлена"
     *     )
     * )
     * 
     * @param int $id ID новости
     * @param UpdateNewsRequest $request
     * @return JsonResponse
     */
    public function update(int $id, UpdateNewsRequest $request): JsonResponse
    {
        try {
            $dto = NewsDTO::fromArray($request->validated());
            $news = $this->newsService->updateNews($id, $dto);
            
            return $this->success(
                ['news' => $news],
                'Новость успешно обновлена'
            );
        } catch (\Exception $e) {
            return $this->error('Ошибка при обновлении новости: ' . $e->getMessage());
        }
    }

    /**
     * Удалить новость
     * 
     * @OA\Delete(
     *     path="/api/v1/news/{id}",
     *     summary="Удалить новость",
     *     tags={"News"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Новость успешно удалена"
     *     )
     * )
     * 
     * @param int $id ID новости
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $result = $this->newsService->deleteNews($id);
            
            if ($result) {
                return $this->success([], 'Новость успешно удалена');
            }
            
            return $this->error('Не удалось удалить новость');
        } catch (\Exception $e) {
            return $this->error('Ошибка при удалении новости: ' . $e->getMessage());
        }
    }
}
