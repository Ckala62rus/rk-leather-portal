<?php

namespace App\Contracts;

use App\DTOs\ContactDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Сервис контактов сотрудников.
 */
interface ContactServiceInterface
{
    public function getAll(): Collection;

    public function getByDepartment(int $departmentId): Collection;

    public function create(ContactDTO $dto): Model;

    public function update(int $id, ContactDTO $dto): Model;

    public function delete(int $id): bool;
}
