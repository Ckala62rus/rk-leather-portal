<?php

namespace App\Services;

use App\Contracts\ContactRepositoryInterface;
use App\Contracts\ContactServiceInterface;
use App\DTOs\ContactDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ContactService implements ContactServiceInterface
{
    public function __construct(
        private readonly ContactRepositoryInterface $contactRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->contactRepository->getAllWithDepartment();
    }

    public function getByDepartment(int $departmentId): Collection
    {
        return $this->contactRepository->getByDepartment($departmentId);
    }

    public function create(ContactDTO $dto): Model
    {
        return $this->contactRepository->createContact($dto->toArray());
    }

    public function update(int $id, ContactDTO $dto): Model
    {
        return $this->contactRepository->updateContact($id, $dto->toArray());
    }

    public function delete(int $id): bool
    {
        return $this->contactRepository->deleteContact($id);
    }
}
