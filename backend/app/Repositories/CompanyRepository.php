<?php

namespace App\Repositories;

use App\Contracts\CompanyRepositoryInterface;
use App\Models\Company;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий компаний (телефонная книга).
 *
 * Сортировка: sort_order, name.
 */
class CompanyRepository extends BaseRepository implements CompanyRepositoryInterface
{
    public function __construct()
    {
        $this->model = new Company();
    }

    /** Компании по sort_order, затем по имени. */
    public function getAllOrdered(): Collection
    {
        return $this->model
            ->newQuery()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function createItem(array $data): Model
    {
        return $this->create($data);
    }

    public function updateItem(int $id, array $data): Model
    {
        return $this->update($id, $data);
    }

    public function deleteItem(int $id): bool
    {
        return $this->delete($id);
    }
}
