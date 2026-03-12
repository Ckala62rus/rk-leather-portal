<?php

namespace App\Repositories;

use App\Contracts\NewsRepositoryInterface;
use App\Models\News;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Репозиторий для работы с новостями
 * 
 * Реализует все методы для работы с новостями в базе данных
 * Наследуется от BaseRepository для базовых CRUD операций
 */
class NewsRepository extends BaseRepository implements NewsRepositoryInterface
{
    /**
     * NewsRepository constructor.
     * 
     * Инициализирует модель News для работы репозитория
     */
    public function __construct()
    {
        $this->model = new News();
    }

    /**
     * Create category video entity
     * 
     * Создает новую новость
     * 
     * @param array $data Данные новости
     * @return Model Созданная новость
     */
    public function createNews(array $data): Model
    {
        return $this->create($data);
    }

    /**
     * Get entity by id
     * 
     * Получает новость по ID
     * 
     * @param int $id ID новости
     * @return Model|null Найденная новость или null
     */
    public function getNewsById(int $id): ?Model
    {
        return $this->getById($id);
    }

    /**
     * Update entity by id
     * 
     * Обновляет новость по ID
     * 
     * @param int $id ID новости
     * @param array $data Данные для обновления
     * @return Model Обновленная новость
     */
    public function updateNews(int $id, array $data): Model
    {
        return $this->update($id, $data);
    }

    /**
     * Delete entity by id
     * 
     * Удаляет новость по ID
     * 
     * @param int $id ID новости
     * @return bool Результат удаления
     */
    public function deleteNews(int $id): bool
    {
        return $this->delete($id);
    }

    /**
     * Get collection entities (retrieve all)
     * 
     * Получает все новости
     * 
     * @return Collection Коллекция всех новостей
     */
    public function getAllNews(): Collection
    {
        return $this->getAll();
    }

    /**
     * Get entities with pagination
     * 
     * Получает все новости с пагинацией
     * 
     * @param int $limit Количество новостей на странице
     * @return LengthAwarePaginator Пагинированная коллекция
     */
    public function getAllNewsWithPagination(int $limit, bool $onlyPublished = false): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if ($onlyPublished) {
            $query->where('is_published', true);
        }

        return $query
            ->orderBy('is_pinned', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(perPage: $limit);
    }

    /**
     * Получить новости по категории
     * 
     * @param int $categoryId ID категории
     * @param int $limit Количество на странице
     * @return LengthAwarePaginator Пагинированная коллекция
     */
    public function getNewsByCategory(int $categoryId, int $limit = 10, bool $onlyPublished = false): LengthAwarePaginator
    {
        $query = $this->model
            ->newQuery()
            ->where('category_id', $categoryId);

        if ($onlyPublished) {
            $query->where('is_published', true);
        }

        return $query
            ->orderBy('is_pinned', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(perPage: $limit);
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
        // TODO: Реализовать логику подсчета просмотров по IP
        // Проверяем, не просматривал ли этот IP уже эту новость
        // Если нет - увеличиваем счетчик
        
        $this->model
            ->newQuery()
            ->where('id', $id)
            ->increment('views_count');
    }

    /**
     * Проверить, является ли новость новой (создана сегодня)
     * 
     * @param int $id ID новости
     * @return bool
     */
    public function isNew(int $id): bool
    {
        $news = $this->getNewsById($id);
        
        if (!$news) {
            return false;
        }
        
        return $news->created_at->isToday();
    }
}
