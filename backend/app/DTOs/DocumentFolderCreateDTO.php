<?php

namespace App\DTOs;

/**
 * DTO создания папки в разделе документов.
 */
class DocumentFolderCreateDTO
{
    public function __construct(
        public readonly int $departmentId,
        public readonly string $name,
        public readonly ?int $parentId = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            departmentId: (int) ($data['department_id'] ?? 0),
            name: $data['name'] ?? '',
            parentId: isset($data['parent_id']) ? (int) $data['parent_id'] : null,
        );
    }
}
