<?php

namespace App\Services;

use App\Contracts\PhonebookGroupRepositoryInterface;
use App\Contracts\PhonebookGroupServiceInterface;
use App\DTOs\PhonebookGroupDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class PhonebookGroupService implements PhonebookGroupServiceInterface
{
    public function __construct(
        private readonly PhonebookGroupRepositoryInterface $phonebookGroupRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->phonebookGroupRepository->getAllOrdered();
    }

    public function create(PhonebookGroupDTO $dto): Model
    {
        return $this->phonebookGroupRepository->createGroup($dto->toArray(), $dto->memberIds);
    }

    public function update(int $id, PhonebookGroupDTO $dto): Model
    {
        return $this->phonebookGroupRepository->updateGroup($id, $dto->toArray(), $dto->memberIds);
    }

    public function delete(int $id): bool
    {
        return $this->phonebookGroupRepository->deleteGroup($id);
    }
}
