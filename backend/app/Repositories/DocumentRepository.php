<?php

namespace App\Repositories;

use App\Contracts\DocumentRepositoryInterface;
use App\Models\Document;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class DocumentRepository extends BaseRepository implements DocumentRepositoryInterface
{
    public function __construct()
    {
        $this->model = new Document();
    }

    public function getByDepartmentAndParent(int $departmentId, ?int $parentId): Collection
    {
        return $this->model
            ->newQuery()
            ->where('department_id', $departmentId)
            ->when(
                $parentId,
                fn($q) => $q->where('parent_id', $parentId),
                fn($q) => $q->whereNull('parent_id')
            )
            ->orderBy('sort_order')
            ->get();
    }

    public function getAllByDepartment(?int $departmentId): Collection
    {
        return $this->model
            ->newQuery()
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->orderBy('sort_order')
            ->get();
    }

    public function getFoldersByDepartment(int $departmentId): Collection
    {
        return $this->model
            ->newQuery()
            ->where('department_id', $departmentId)
            ->where('type', 'folder')
            ->orderBy('sort_order')
            ->get(['id', 'name', 'parent_id']);
    }

    public function createDocument(array $data): Model
    {
        return $this->create($data);
    }

    public function findById(int $id): ?Model
    {
        return $this->getById($id);
    }

    public function getChildren(int $parentId): Collection
    {
        return $this->model
            ->newQuery()
            ->where('parent_id', $parentId)
            ->get();
    }

    public function deleteDocument(int $id): bool
    {
        return $this->delete($id);
    }
}
