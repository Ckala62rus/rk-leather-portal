<?php

namespace App\Services;

use App\Contracts\PhonebookRepositoryInterface;
use App\Contracts\PhonebookServiceInterface;
use App\DTOs\PhonebookDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Сервис телефонной книги.
 *
 * Делегирует в репозиторий. getForPublic — для страницы /phonebook с поиском.
 */
class PhonebookService implements PhonebookServiceInterface
{
    public function __construct(
        private readonly PhonebookRepositoryInterface $phonebookRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->phonebookRepository->getAllOrdered();
    }

    public function getForPublic(?string $search): Collection
    {
        return $this->phonebookRepository->getForPublic($search);
    }

    public function create(PhonebookDTO $dto): Model
    {
        return $this->phonebookRepository->createItem($dto->toArray());
    }

    public function update(int $id, PhonebookDTO $dto): Model
    {
        return $this->phonebookRepository->updateItem($id, $dto->toArray());
    }

    public function delete(int $id): bool
    {
        return $this->phonebookRepository->deleteItem($id);
    }
}
