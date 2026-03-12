<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий документов (древовидная структура: папки и файлы).
 */
interface DocumentRepositoryInterface extends BaseRepositoryInterface
{
    public function getByDepartmentAndParent(int $departmentId, ?int $parentId): Collection;

    public function getAllByDepartment(?int $departmentId): Collection;

    public function getFoldersByDepartment(int $departmentId): Collection;

    public function createDocument(array $data): Model;

    public function findById(int $id): ?Model;

    public function getChildren(int $parentId): Collection;

    public function deleteDocument(int $id): bool;
}
