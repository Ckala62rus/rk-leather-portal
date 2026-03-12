<?php

namespace App\DTOs;

/**
 * DTO для записи телефонной книги.
 *
 * Используется при создании и обновлении контакта.
 */
class PhonebookDTO
{
    public function __construct(
        public readonly string $fullName,
        public readonly ?string $position = null,
        public readonly ?int $companyId = null,
        public readonly ?string $phone = null,
        public readonly ?string $mobile = null,
        public readonly ?string $email = null,
        public readonly ?int $sortOrder = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            fullName: $data['full_name'] ?? '',
            position: $data['position'] ?? null,
            companyId: isset($data['company_id']) ? (int) $data['company_id'] : null,
            phone: $data['phone'] ?? null,
            mobile: $data['mobile'] ?? null,
            email: $data['email'] ?? null,
            sortOrder: isset($data['sort_order']) ? (int) $data['sort_order'] : null,
        );
    }

    public function toArray(): array
    {
        $arr = [
            'full_name' => $this->fullName,
            'position' => $this->position,
            'company_id' => $this->companyId,
            'phone' => $this->phone,
            'mobile' => $this->mobile,
            'email' => $this->email,
        ];
        if ($this->sortOrder !== null) {
            $arr['sort_order'] = $this->sortOrder;
        }
        return $arr;
    }
}
