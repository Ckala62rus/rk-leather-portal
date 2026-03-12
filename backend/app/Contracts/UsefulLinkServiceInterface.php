<?php

namespace App\Contracts;

use App\DTOs\UsefulLinkDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Сервис полезных ссылок (меню в шапке портала).
 */
interface UsefulLinkServiceInterface
{
    /** Все ссылки для админки. */
    public function getAll(): Collection;

    /** Активные ссылки для шапки сайта. */
    public function getActive(): Collection;

    public function create(UsefulLinkDTO $dto): Model;

    public function update(int $id, UsefulLinkDTO $dto): Model;

    public function delete(int $id): bool;
}
