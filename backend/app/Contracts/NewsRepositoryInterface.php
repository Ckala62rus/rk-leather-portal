<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Интерфейс репозитория для работы с новостями
 */
interface NewsRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Создать новость
     * 
     * @param array $data Данные новости
     * @return Model Созданная новость
     */
    public function createNews(array $data): Model;

    /**
     * Получить новость по ID
     * 
     * @param int $id ID новости
     * @return Model|null Найденная новость или null
     */
    public function getNewsById(int $id): ?Model;

    /**
     * Обновить новость по ID
     * 
     * @param int $id ID новости
     * @param array $data Данные для обновления
     * @return Model Обновленная новость
     */
    public function updateNews(int $id, array $data): Model;

    /**
     * Удалить новость по ID
     * 
     * @param int $id ID новости
     * @return bool Результат удаления
     */
    public function deleteNews(int $id): bool;

    /**
     * Получить все новости
     * 
     * @return Collection Коллекция всех новостей
     */
    public function getAllNews(): Collection;

    /**
     * Получить все новости с пагинацией
     * 
     * @param int $limit Количество новостей на странице
     * @return LengthAwarePaginator Пагинированная коллекция
     */
    public function getAllNewsWithPagination(int $limit, bool $onlyPublished = false): LengthAwarePaginator;

    /**
     * Получить новости по категории
     * 
     * @param int $categoryId ID категории
     * @param int $limit Количество на странице
     * @return LengthAwarePaginator Пагинированная коллекция
     */
    public function getNewsByCategory(int $categoryId, int $limit = 10, bool $onlyPublished = false): LengthAwarePaginator;

    /**
     * Увеличить счетчик просмотров
     * 
     * @param int $id ID новости
     * @param string $ip IP адрес просмотра
     * @return void
     */
    public function incrementViews(int $id, string $ip): void;

    /**
     * Проверить, является ли новость новой (создана сегодня)
     * 
     * @param int $id ID новости
     * @return bool
     */
    public function isNew(int $id): bool;
}
