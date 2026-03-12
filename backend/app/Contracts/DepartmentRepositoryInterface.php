<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий отделов (для документов, контактов).
 */
interface DepartmentRepositoryInterface extends BaseRepositoryInterface
{
    public function getAllOrdered(): Collection;

    public function getDepartmentById(int $id): ?Model;
}
