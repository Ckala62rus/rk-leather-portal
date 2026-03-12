<?php

namespace App\Repositories;

use App\Contracts\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Базовый репозиторий
 * 
 * Реализует стандартные CRUD операции для всех репозиториев
 * Все репозитории должны наследоваться от этого класса
 * 
 * @property Model $model Модель, с которой работает репозиторий
 */
abstract class BaseRepository implements BaseRepositoryInterface
{
    /** @var Model $model */
    protected Model $model;

    /**
     * Create
     * 
     * Создает новую запись в базе данных
     * 
     * @param array $data Данные для создания
     * @return Model Созданная модель
     */
    public function create(array $data): Model
    {
        return $this->model
            ->newQuery()
            ->create($data);
    }

    /**
     * Read
     * 
     * Получает запись по ID
     * 
     * @param int $id ID записи
     * @return Model|null Найденная модель или null
     */
    public function getById(int $id): ?Model
    {
        return $this->model
            ->newQuery()
            ->find($id);
    }

    /**
     * Update
     * 
     * Обновляет запись по ID
     * 
     * @param int $id ID записи
     * @param array $data Данные для обновления
     * @return Model Обновленная модель
     */
    public function update(int $id, array $data): Model
    {
        $model = $this->getById($id);
        $model->update($data);

        return $model;
    }

    /**
     * Delete
     * 
     * Удаляет запись по ID
     * 
     * @param int $id ID записи
     * @return bool Результат удаления
     */
    public function delete(int $id): bool
    {
        return $this->model
            ->newQuery()
            ->destroy($id);
    }

    /**
     * Get all
     * 
     * Получает все записи
     * 
     * @return Collection Коллекция всех записей
     */
    public function getAll(): Collection
    {
        return $this->model
            ->newQuery()
            ->get();
    }

    /**
     * Get all with pagination
     * 
     * Получает все записи с пагинацией
     * 
     * @param int $limit Количество записей на странице
     * @return LengthAwarePaginator Пагинированная коллекция
     */
    public function getAllWithPagination(int $limit): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->paginate(perPage: $limit);
    }
}
