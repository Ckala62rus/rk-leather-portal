<?php

namespace App\Repositories;

use App\Contracts\PhonebookRepositoryInterface;
use App\Models\Phonebook;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий телефонной книги.
 *
 * Сортировка: компании (sort_order), затем ФИО. Поиск по ФИО, должности, телефону, email, компании.
 */
class PhonebookRepository extends BaseRepository implements PhonebookRepositoryInterface
{
    public function __construct()
    {
        $this->model = new Phonebook();
    }

    /** Для админки: все записи с компанией, сортировка по компании и ФИО. */
    public function getAllOrdered(): Collection
    {
        return $this->baseOrderedQuery()->get();
    }

    /** Для /phonebook: те же записи + опциональный поиск по всем полям (LIKE). */
    public function getForPublic(?string $search): Collection
    {
        $q = $this->baseOrderedQuery();
        if ($search !== null && $search !== '') {
            $term = '%' . addcslashes($search, '%_\\') . '%';
            $q->where(function (Builder $b) use ($term) {
                $b->where('phonebook.full_name', 'like', $term)
                    ->orWhere('phonebook.position', 'like', $term)
                    ->orWhere('phonebook.phone', 'like', $term)
                    ->orWhere('phonebook.mobile', 'like', $term)
                    ->orWhere('phonebook.email', 'like', $term)
                    ->orWhere('companies.name', 'like', $term);
            });
        }
        return $q->get();
    }

    /** Базовый запрос: join companies, сортировка, eager load company. */
    private function baseOrderedQuery(): Builder
    {
        return $this->model
            ->newQuery()
            ->select('phonebook.*')
            ->leftJoin('companies', 'phonebook.company_id', '=', 'companies.id')
            ->orderByRaw('coalesce(companies.sort_order, 999999) asc')
            ->orderBy('phonebook.full_name')
            ->with('company');
    }

    public function createItem(array $data): Model
    {
        return $this->create($data);
    }

    public function updateItem(int $id, array $data): Model
    {
        return $this->update($id, $data);
    }

    public function deleteItem(int $id): bool
    {
        return $this->delete($id);
    }
}
