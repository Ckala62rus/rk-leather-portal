<?php

namespace App\Contracts;

use App\Models\Department;
use Illuminate\Support\Collection;

/**
 * Интерфейс сервиса департаментов
 */
interface DepartmentServiceInterface
{
    /**
     * Получить все департаменты
     * 
     * @return Collection
     */
    public function getAllDepartments(): Collection;

    /**
     * Получить департамент по ID
     * 
     * @param int $id
     * @return Department|null
     */
    public function getDepartmentById(int $id): ?Department;
}
