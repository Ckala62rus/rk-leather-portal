<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Базовый интерфейс для всех репозиториев
 * 
 * Определяет стандартный набор методов CRUD операций
 * Все репозитории должны реализовывать этот интерфейс
 */
interface BaseRepositoryInterface
{
    /**
     * Создать новую запись
     * 
     * @param array $data Данные для создания
     * @return Model Созданная модель
     */
    public function create(array $data): Model;

    /**
     * Получить запись по ID
     * 
     * @param int $id ID записи
     * @return Model|null Найденная модель или null
     */
    public function getById(int $id): ?Model;

    /**
     * Обновить запись по ID
     * 
     * @param int $id ID записи
     * @param array $data Данные для обновления
     * @return Model Обновленная модель
     */
    public function update(int $id, array $data): Model;

    /**
     * Удалить запись по ID
     * 
     * @param int $id ID записи
     * @return bool Результат удаления
     */
    public function delete(int $id): bool;

    /**
     * Получить все записи
     * 
     * @return Collection Коллекция всех записей
     */
    public function getAll(): Collection;

    /**
     * Получить все записи с пагинацией
     * 
     * @param int $limit Количество записей на странице
     * @return LengthAwarePaginator Пагинированная коллекция
     */
    public function getAllWithPagination(int $limit): LengthAwarePaginator;
}
