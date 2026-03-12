<?php

namespace App\DTOs;

/**
 * DTO для контакта сотрудника.
 *
 * Используется при создании и обновлении контакта.
 */
class ContactDTO
{
    public function __construct(
        public readonly int $departmentId,
        public readonly string $fullName,
        public readonly ?string $position = null,
        public readonly ?string $email = null,
        public readonly ?string $phone = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            departmentId: (int) ($data['department_id'] ?? 0),
            fullName: $data['full_name'] ?? '',
            position: $data['position'] ?? null,
            email: $data['email'] ?? null,
            phone: $data['phone'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'department_id' => $this->departmentId,
            'full_name' => $this->fullName,
            'position' => $this->position,
            'email' => $this->email,
            'phone' => $this->phone,
        ];
    }
}
