<?php

namespace App\DTOs;

/**
 * DTO для полезной ссылки.
 *
 * Используется при создании и обновлении ссылки в навигации.
 */
class UsefulLinkDTO
{
    public function __construct(
        public readonly string $title,
        public readonly string $url,
        public readonly int $sortOrder = 0,
        public readonly bool $isActive = true,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'] ?? '',
            url: $data['url'] ?? '',
            sortOrder: (int) ($data['sort_order'] ?? 0),
            isActive: (bool) ($data['is_active'] ?? true),
        );
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'url' => $this->url,
            'sort_order' => $this->sortOrder,
            'is_active' => $this->isActive,
        ];
    }
}
