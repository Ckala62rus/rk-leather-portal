<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\NewsDTO;
use App\Http\Requests\News\StoreNewsRequest;
use App\Http\Requests\News\UpdateNewsRequest;
use App\Contracts\NewsServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Контроллер админки для управления новостями
 * 
 * Предоставляет CRUD операции для администраторов
 */
class NewsAdminController extends AdminController
{
    public function __construct(
        private readonly NewsServiceInterface $newsService
    ) {
        parent::__construct();
    }

    /**
     * Получить список всех новостей для админки
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $limit = $request->get('limit', 20);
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
            ], 'Новости получены');
        } catch (\Exception $e) {
            return $this->error('Ошибка при получении новостей: ' . $e->getMessage());
        }
    }

    /**
     * Создать новость
     * 
     * @param StoreNewsRequest $request
     * @return JsonResponse
     */
    public function store(StoreNewsRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $data['author_id'] = $request->user()->id;
            
            $dto = NewsDTO::fromArray($data);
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
