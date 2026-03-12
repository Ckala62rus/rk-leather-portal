<?php

namespace App\DTOs;

/**
 * DTO учётных данных для входа (LDAP/локальный логин).
 *
 * Используется при авторизации через Auth и API AuthController.
 */
class LoginCredentialsDTO
{
    public function __construct(
        public readonly string $username,
        public readonly string $password,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            username: $data['username'] ?? '',
            password: $data['password'] ?? '',
        );
    }
}
