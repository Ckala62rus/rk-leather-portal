<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий контактов сотрудников (страница «Контакты»).
 */
interface ContactRepositoryInterface extends BaseRepositoryInterface
{
    /** Все контакты с подгрузкой отдела. */
    public function getAllWithDepartment(): Collection;

    public function getByDepartment(int $departmentId): Collection;

    public function createContact(array $data): Model;

    public function updateContact(int $id, array $data): Model;

    public function deleteContact(int $id): bool;
}
