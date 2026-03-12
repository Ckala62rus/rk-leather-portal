<?php

namespace App\DTOs;

use Illuminate\Http\UploadedFile;

/**
 * DTO создания файла в разделе документов.
 */
class DocumentFileCreateDTO
{
    public function __construct(
        public readonly int $departmentId,
        public readonly string $name,
        public readonly UploadedFile $file,
        public readonly ?int $parentId = null,
    ) {}

    public static function fromArray(array $data, UploadedFile $file): self
    {
        return new self(
            departmentId: (int) ($data['department_id'] ?? 0),
            name: $data['name'] ?? '',
            file: $file,
            parentId: isset($data['parent_id']) ? (int) $data['parent_id'] : null,
        );
    }
}
