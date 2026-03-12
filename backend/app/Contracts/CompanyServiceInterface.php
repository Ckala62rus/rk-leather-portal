<?php

namespace App\Contracts;

use App\DTOs\CompanyDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Сервис компаний (для телефонной книги).
 *
 * CRUD компаний, сортировка по порядку отображения.
 */
interface CompanyServiceInterface
{
    /** Все компании для выбора в админке. */
    public function getAll(): Collection;

    public function create(CompanyDTO $dto): Model;

    public function update(int $id, CompanyDTO $dto): Model;

    public function delete(int $id): bool;
}
