<?php

namespace App\Repositories;

use App\Contracts\DepartmentRepositoryInterface;
use App\Models\Department;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class DepartmentRepository extends BaseRepository implements DepartmentRepositoryInterface
{
    public function __construct()
    {
        $this->model = new Department();
    }

    public function getAllOrdered(): Collection
    {
        return $this->model
            ->newQuery()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function getDepartmentById(int $id): ?Model
    {
        return $this->getById($id);
    }
}
