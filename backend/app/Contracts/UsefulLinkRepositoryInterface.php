<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий полезных ссылок (навигация в шапке).
 */
interface UsefulLinkRepositoryInterface extends BaseRepositoryInterface
{
    /** Все ссылки для админки. */
    public function getAllOrdered(): Collection;

    /** Активные ссылки для публичной навигации. */
    public function getActiveOrdered(): Collection;

    public function createLink(array $data): Model;

    public function updateLink(int $id, array $data): Model;

    public function deleteLink(int $id): bool;
}
