<?php

namespace App\DTOs;

/**
 * DTO для компании (телефонная книга).
 *
 * Используется при создании и обновлении компании.
 */
class CompanyDTO
{
    public function __construct(
        public readonly string $name,
        public readonly int $sortOrder = 0,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? '',
            sortOrder: (int) ($data['sort_order'] ?? 0),
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'sort_order' => $this->sortOrder,
        ];
    }
}
