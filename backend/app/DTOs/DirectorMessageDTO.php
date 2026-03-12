<?php

namespace App\DTOs;

/**
 * Data Transfer Object для сообщения генеральному директору
 */
class DirectorMessageDTO
{
    public function __construct(
        public readonly string $topic,
        public readonly string $message,
        public readonly ?string $name = null,
        public readonly ?string $phone = null,
        public readonly ?string $email = null,
        public readonly ?string $ipAddress = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            topic: $data['topic'] ?? '',
            message: $data['message'] ?? '',
            name: $data['name'] ?? null,
            phone: $data['phone'] ?? null,
            email: $data['email'] ?? null,
            ipAddress: $data['ip_address'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'topic' => $this->topic,
            'message' => $this->message,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'ip_address' => $this->ipAddress,
        ];
    }
}
