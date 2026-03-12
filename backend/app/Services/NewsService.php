<?php

namespace App\Services;

use App\Contracts\NewsRepositoryInterface;
use App\Contracts\NewsServiceInterface;
use App\Contracts\CacheServiceInterface;
use App\DTOs\NewsDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

/**
 * Сервисный слой для работы с новостями
 * 
 * Содержит всю бизнес-логику работы с новостями
 * Работает с репозиториями и DTO
 */
class NewsService implements NewsServiceInterface
{
    /**
     * @param NewsRepositoryInterface $newsRepository Репозиторий новостей
     * @param CacheService $cacheService Сервис кеширования
     */
    public function __construct(
        private readonly NewsRepositoryInterface $newsRepository,
        private readonly CacheServiceInterface $cacheService
    ) {}

    /**
     * Создать новость
     * 
     * @param NewsDTO $dto DTO с данными новости
     * @return Model Созданная новость
     */
    public function createNews(NewsDTO $dto): Model
    {
        try {
            $data = $dto->toArray();
            
            // Удаляем null значения для корректной работы с БД
            $data = array_filter($data, fn($value) => $value !== null);
            
            $news = $this->newsRepository->createNews($data);
            
            // Инвалидируем кеш после создания
            $this->cacheService->invalidateNewsCache();
            
            Log::info('Новость создана', ['news_id' => $news->id]);
            
            return $news;
        } catch (\Exception $e) {
            Log::error('Ошибка при создании новости', [
                'error' => $e->getMessage(),
                'dto' => $dto->toArray()
            ]);
            throw $e;
        }
    }

    /**
     * Получить новость по ID
     * 
     * @param int $id ID новости
     * @return Model|null Найденная новость или null
     */
    public function getNewsById(int $id): ?Model
    {
        $cacheKey = "news_{$id}";
        
        return $this->cacheService->rememberNews($cacheKey, function () use ($id) {
            return $this->newsRepository->getNewsById($id);
        }, 3600);
    }

    /**
     * Обновить новость
     * 
     * @param int $id ID новости
     * @param NewsDTO $dto DTO с данными для обновления
     * @return Model Обновленная новость
     */
    public function updateNews(int $id, NewsDTO $dto): Model
    {
        try {
            $data = $dto->toArray();
            $data = array_filter($data, fn($value) => $value !== null);
            
            $news = $this->newsRepository->updateNews($id, $data);
            
            // Инвалидируем кеш после обновления
            $this->cacheService->invalidateNewsCache();
            
            Log::info('Новость обновлена', ['news_id' => $id]);
            
            return $news;
        } catch (\Exception $e) {
            Log::error('Ошибка при обновлении новости', [
                'error' => $e->getMessage(),
                'news_id' => $id,
                'dto' => $dto->toArray()
            ]);
            throw $e;
        }
    }

    /**
     * Удалить новость
     * 
     * @param int $id ID новости
     * @return bool Результат удаления
     */
    public function deleteNews(int $id): bool
    {
        try {
            $result = $this->newsRepository->deleteNews($id);
            
            if ($result) {
                // Инвалидируем кеш после удаления
                $this->cacheService->invalidateNewsCache();
                
                Log::info('Новость удалена', ['news_id' => $id]);
            }
            
            return $result;
        } catch (\Exception $e) {
            Log::error('Ошибка при удалении новости', [
                'error' => $e->getMessage(),
                'news_id' => $id
            ]);
            throw $e;
        }
    }

    /**
     * Получить все новости с пагинацией
     * 
     * @param int $limit Количество новостей на странице
     * @param int|null $categoryId ID категории для фильтрации
     * @return LengthAwarePaginator Пагинированная коллекция
     */
    public function getAllNews(int $limit = 10, ?int $categoryId = null, bool $onlyPublished = false): LengthAwarePaginator
    {
        $cacheKey = "news_list_{$limit}_{$categoryId}_{$onlyPublished}";
        
        return $this->cacheService->rememberNews($cacheKey, function () use ($limit, $categoryId, $onlyPublished) {
            if ($categoryId) {
                return $this->newsRepository->getNewsByCategory($categoryId, $limit, $onlyPublished);
            }
            
            return $this->newsRepository->getAllNewsWithPagination($limit, $onlyPublished);
        }, 1800);
    }

    /**
     * Увеличить счетчик просмотров
     * 
     * @param int $id ID новости
     * @param string $ip IP адрес просмотра
     * @return void
     */
    public function incrementViews(int $id, string $ip): void
    {
        $this->newsRepository->incrementViews($id, $ip);
        
        // Инвалидируем кеш конкретной новости
        $this->cacheService->invalidateNewsItem($id);
    }

    /**
     * Проверить, является ли новость новой
     * 
     * @param int $id ID новости
     * @return bool
     */
    public function isNew(int $id): bool
    {
        return $this->newsRepository->isNew($id);
    }
}
