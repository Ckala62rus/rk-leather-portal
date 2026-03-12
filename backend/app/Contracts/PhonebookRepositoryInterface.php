<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий телефонной книги.
 *
 * Записи упорядочены по компании (sort_order), затем по ФИО.
 */
interface PhonebookRepositoryInterface extends BaseRepositoryInterface
{
    /** Все записи для админки (компания + ФИО). */
    public function getAllOrdered(): Collection;

    /**
     * Записи для публичной страницы /phonebook.
     *
     * @param string|null $search Поиск по ФИО, должности, телефону, email, названию компании
     * @return Collection<Model>
     */
    public function getForPublic(?string $search): Collection;

    public function createItem(array $data): Model;

    public function updateItem(int $id, array $data): Model;

    public function deleteItem(int $id): bool;
}
