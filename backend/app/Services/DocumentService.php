<?php

namespace App\Services;

use App\Contracts\DocumentRepositoryInterface;
use App\Contracts\DocumentServiceInterface;
use App\DTOs\DocumentFileCreateDTO;
use App\DTOs\DocumentFolderCreateDTO;
use App\Models\Document;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class DocumentService implements DocumentServiceInterface
{
    public function __construct(
        private readonly DocumentRepositoryInterface $documentRepository,
        private readonly FileService $fileService
    ) {}

    public function getByDepartment(int $departmentId, ?int $parentId = null): Collection
    {
        return $this->documentRepository->getByDepartmentAndParent($departmentId, $parentId);
    }

    public function getAll(?int $departmentId = null): Collection
    {
        return $this->documentRepository->getAllByDepartment($departmentId);
    }

    public function getFolderTree(int $departmentId): array
    {
        $folders = $this->documentRepository->getFoldersByDepartment($departmentId);

        $items = $folders->map(function ($folder) {
            return [
                'id' => $folder->id,
                'label' => $folder->name,
                'parent_id' => $folder->parent_id,
                'children' => [],
            ];
        })->keyBy('id')->all();

        $tree = [];
        foreach ($items as $id => $item) {
            if ($item['parent_id'] && isset($items[$item['parent_id']])) {
                $items[$item['parent_id']]['children'][] = &$items[$id];
            } else {
                $tree[] = &$items[$id];
            }
        }

        return $tree;
    }

    public function createFolder(DocumentFolderCreateDTO $dto): Model
    {
        return $this->documentRepository->createDocument([
            'department_id' => $dto->departmentId,
            'parent_id' => $dto->parentId,
            'name' => $dto->name,
            'type' => 'folder',
        ]);
    }

    public function createFile(DocumentFileCreateDTO $dto): Model
    {
        $document = $this->documentRepository->createDocument([
            'department_id' => $dto->departmentId,
            'parent_id' => $dto->parentId,
            'name' => $dto->name,
            'type' => 'file',
        ]);

        $this->fileService->attachFileToDocument($document, $dto->file);

        return $document;
    }

    public function delete(int $id): bool
    {
        $document = $this->documentRepository->findById($id);
        if (!$document) {
            return false;
        }

        $children = $this->documentRepository->getChildren($document->id);
        foreach ($children as $child) {
            $this->delete($child->id);
        }

        $document->clearMediaCollection('files');

        return (bool) $document->delete();
    }
}
