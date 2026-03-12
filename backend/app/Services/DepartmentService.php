<?php

namespace App\Services;

use App\Contracts\DepartmentRepositoryInterface;
use App\Contracts\DepartmentServiceInterface;
use App\Models\Department;
use Illuminate\Support\Collection;

/**
 * Сервисный слой для работы с департаментами
 */
class DepartmentService implements DepartmentServiceInterface
{
    public function __construct(
        private readonly DepartmentRepositoryInterface $departmentRepository
    ) {}

    /**
     * Получить все департаменты
     * 
     * @return Collection
     */
    public function getAllDepartments(): Collection
    {
        return $this->departmentRepository->getAllOrdered();
    }

    /**
     * Получить департамент по ID
     * 
     * @param int $id ID департамента
     * @return Department|null
     */
    public function getDepartmentById(int $id): ?Department
    {
        return $this->departmentRepository->getDepartmentById($id);
    }
}
