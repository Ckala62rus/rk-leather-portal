<?php

namespace App\Contracts;

use App\DTOs\PhonebookDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Сервис телефонной книги.
 *
 * CRUD контактов, поиск для публичной страницы.
 */
interface PhonebookServiceInterface
{
    /** Все записи для админки. */
    public function getAll(): Collection;

    /** Записи для /phonebook с опциональным поиском. */
    public function getForPublic(?string $search): Collection;

    public function create(PhonebookDTO $dto): Model;

    public function update(int $id, PhonebookDTO $dto): Model;

    public function delete(int $id): bool;
}
