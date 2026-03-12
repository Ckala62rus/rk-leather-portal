<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий компаний (для телефонной книги).
 *
 * Компании сортируются по sort_order, затем по имени.
 */
interface CompanyRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Все компании, отсортированные по sort_order, name.
     */
    public function getAllOrdered(): Collection;

    public function createItem(array $data): Model;

    public function updateItem(int $id, array $data): Model;

    public function deleteItem(int $id): bool;
}
