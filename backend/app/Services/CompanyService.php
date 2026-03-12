<?php

namespace App\Services;

use App\Contracts\CompanyRepositoryInterface;
use App\Contracts\CompanyServiceInterface;
use App\DTOs\CompanyDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Сервис компаний (для телефонной книги). CRUD, сортировка по sort_order.
 */
class CompanyService implements CompanyServiceInterface
{
    public function __construct(
        private readonly CompanyRepositoryInterface $companyRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->companyRepository->getAllOrdered();
    }

    public function create(CompanyDTO $dto): Model
    {
        return $this->companyRepository->createItem($dto->toArray());
    }

    public function update(int $id, CompanyDTO $dto): Model
    {
        return $this->companyRepository->updateItem($id, $dto->toArray());
    }

    public function delete(int $id): bool
    {
        return $this->companyRepository->deleteItem($id);
    }
}
