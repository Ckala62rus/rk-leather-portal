<?php

namespace App\DTOs;

use Illuminate\Http\UploadedFile;

/**
 * DTO видео RkTube.
 */
class RkTubeVideoDTO
{
    public function __construct(
        public readonly string $title,
        public readonly ?string $description = null,
        public readonly ?int $categoryId = null,
        public readonly int $sortOrder = 0,
        public readonly ?UploadedFile $videoFile = null,
        public readonly ?UploadedFile $preview = null,
    ) {}

    public static function fromArray(array $data, ?UploadedFile $videoFile = null, ?UploadedFile $preview = null): self
    {
        return new self(
            title: $data['title'] ?? '',
            description: $data['description'] ?? null,
            categoryId: isset($data['category_id']) ? (int) $data['category_id'] : null,
            sortOrder: (int) ($data['sort_order'] ?? 0),
            videoFile: $videoFile ?? $data['video_file'] ?? null,
            preview: $preview ?? $data['preview'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'category_id' => $this->categoryId,
            'sort_order' => $this->sortOrder,
        ];
    }
}
