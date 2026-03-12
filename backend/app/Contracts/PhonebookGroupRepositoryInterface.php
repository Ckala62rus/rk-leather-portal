<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий групповых номеров (общие телефоны отделов).
 */
interface PhonebookGroupRepositoryInterface extends BaseRepositoryInterface
{
    public function getAllOrdered(): Collection;

    public function createGroup(array $data, array $memberIds = []): Model;

    public function updateGroup(int $id, array $data, array $memberIds = []): Model;

    public function deleteGroup(int $id): bool;
}
