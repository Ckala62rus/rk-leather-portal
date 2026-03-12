<?php

namespace App\DTOs;

use Illuminate\Http\UploadedFile;

/**
 * DTO альбома фотогалереи.
 */
class PhotoAlbumDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $slug,
        public readonly ?string $description = null,
        public readonly ?string $date = null,
        public readonly int $sortOrder = 0,
        public readonly ?UploadedFile $preview = null,
    ) {}

    public static function fromArray(array $data, ?UploadedFile $preview = null): self
    {
        return new self(
            name: $data['name'] ?? '',
            slug: $data['slug'] ?? \Illuminate\Support\Str::slug($data['name'] ?? ''),
            description: $data['description'] ?? null,
            date: isset($data['date']) && $data['date'] ? $data['date'] : null,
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
            'date' => $this->date,
            'sort_order' => $this->sortOrder,
        ];
    }
}
