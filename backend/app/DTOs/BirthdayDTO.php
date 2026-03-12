<?php

namespace App\DTOs;

/**
 * DTO для дня рождения.
 *
 * Используется при создании и обновлении записи.
 */
class BirthdayDTO
{
    public function __construct(
        public readonly string $fullName,
        public readonly ?string $department = null,
        public readonly string $birthday = '',
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            fullName: $data['full_name'] ?? '',
            department: $data['department'] ?? null,
            birthday: $data['birthday'] ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'full_name' => $this->fullName,
            'department' => $this->department,
            'birthday' => $this->birthday,
        ];
    }
}
