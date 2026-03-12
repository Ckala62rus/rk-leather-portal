<?php

namespace App\DTOs;

use Illuminate\Http\UploadedFile;

/**
 * DTO плейлиста RkTube.
 */
class RkTubePlaylistDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $slug,
        public readonly ?string $description = null,
        public readonly ?int $categoryId = null,
        public readonly int $sortOrder = 0,
        public readonly ?UploadedFile $preview = null,
    ) {}

    public static function fromArray(array $data, ?UploadedFile $preview = null): self
    {
        return new self(
            name: $data['name'] ?? '',
            slug: $data['slug'] ?? \Illuminate\Support\Str::slug($data['name'] ?? ''),
            description: $data['description'] ?? null,
            categoryId: isset($data['category_id']) ? (int) $data['category_id'] : null,
            sortOrder: (int) ($data['sort_order'] ?? 0),
            preview: $preview ?? $data['preview'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'category_id' => $this->categoryId,
            'sort_order' => $this->sortOrder,
        ];
    }
}
