<?php

namespace App\Contracts;

use App\DTOs\DocumentFileCreateDTO;
use App\DTOs\DocumentFolderCreateDTO;
use App\Models\Document;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Сервис документов: папки, файлы, дерево по отделам.
 */
interface DocumentServiceInterface
{
    public function getByDepartment(int $departmentId, ?int $parentId = null): Collection;

    public function getAll(?int $departmentId = null): Collection;

    /** Дерево папок для навигации. */
    public function getFolderTree(int $departmentId): array;

    public function createFolder(DocumentFolderCreateDTO $dto): Model;

    public function createFile(DocumentFileCreateDTO $dto): Model;

    public function delete(int $id): bool;
}
