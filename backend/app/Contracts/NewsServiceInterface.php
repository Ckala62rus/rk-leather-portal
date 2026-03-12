<?php

namespace App\Contracts;

use App\DTOs\NewsDTO;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Интерфейс сервиса новостей
 * 
 * Определяет методы бизнес-логики для работы с новостями
 */
interface NewsServiceInterface
{
    /**
     * Создать новость
     * 
     * @param NewsDTO $dto DTO с данными новости
     * @return Model
     */
    public function createNews(NewsDTO $dto): Model;

    /**
     * Получить новость по ID
     * 
     * @param int $id
     * @return Model|null
     */
    public function getNewsById(int $id): ?Model;

    /**
     * Обновить новость
     * 
     * @param int $id
     * @param NewsDTO $dto
     * @return Model
     */
    public function updateNews(int $id, NewsDTO $dto): Model;

    /**
     * Удалить новость
     * 
     * @param int $id
     * @return bool
     */
    public function deleteNews(int $id): bool;

    /**
     * Получить список новостей с пагинацией
     * 
     * @param int $limit
     * @param int|null $categoryId
     * @return LengthAwarePaginator
     */
    public function getAllNews(int $limit = 10, ?int $categoryId = null, bool $onlyPublished = false): LengthAwarePaginator;

    /**
     * Увеличить счетчик просмотров
     * 
     * @param int $id
     * @param string $ip
     * @return void
     */
    public function incrementViews(int $id, string $ip): void;

    /**
     * Проверить, является ли новость новой
     * 
     * @param int $id
     * @return bool
     */
    public function isNew(int $id): bool;
}
