<?php

namespace App\Contracts;

use App\DTOs\PhonebookGroupDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Сервис групповых номеров (страница «Групповые номера»).
 */
interface PhonebookGroupServiceInterface
{
    public function getAll(): Collection;

    public function create(PhonebookGroupDTO $dto): Model;

    public function update(int $id, PhonebookGroupDTO $dto): Model;

    public function delete(int $id): bool;
}
