<?php

namespace App\Services;

use App\Contracts\UsefulLinkRepositoryInterface;
use App\Contracts\UsefulLinkServiceInterface;
use App\DTOs\UsefulLinkDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Сервис полезных ссылок (меню в шапке). getActive — для публичной навигации.
 */
class UsefulLinkService implements UsefulLinkServiceInterface
{
    public function __construct(
        private readonly UsefulLinkRepositoryInterface $usefulLinkRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->usefulLinkRepository->getAllOrdered();
    }

    public function getActive(): Collection
    {
        return $this->usefulLinkRepository->getActiveOrdered();
    }

    public function create(UsefulLinkDTO $dto): Model
    {
        return $this->usefulLinkRepository->createLink($dto->toArray());
    }

    public function update(int $id, UsefulLinkDTO $dto): Model
    {
        return $this->usefulLinkRepository->updateLink($id, $dto->toArray());
    }

    public function delete(int $id): bool
    {
        return $this->usefulLinkRepository->deleteLink($id);
    }
}
