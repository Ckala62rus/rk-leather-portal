<?php

namespace App\DTOs;

/**
 * DTO для группового номера телефонной книги.
 *
 * Используется при создании и обновлении группы.
 */
class PhonebookGroupDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $phone,
        public readonly ?string $description = null,
        public readonly int $sortOrder = 0,
        public readonly ?int $companyId = null,
        public readonly array $memberIds = [],
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? '',
            phone: $data['phone'] ?? '',
            description: $data['description'] ?? null,
            sortOrder: (int) ($data['sort_order'] ?? 0),
            companyId: isset($data['company_id']) ? (int) $data['company_id'] : null,
            memberIds: isset($data['member_ids']) && is_array($data['member_ids'])
                ? array_map('intval', array_filter($data['member_ids'])) : [],
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'phone' => $this->phone,
            'description' => $this->description,
            'sort_order' => $this->sortOrder,
            'company_id' => $this->companyId,
        ];
    }
}
