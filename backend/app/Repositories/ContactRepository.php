<?php

namespace App\Repositories;

use App\Contracts\ContactRepositoryInterface;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ContactRepository extends BaseRepository implements ContactRepositoryInterface
{
    public function __construct()
    {
        $this->model = new Contact();
    }

    public function getAllWithDepartment(): Collection
    {
        return $this->model
            ->newQuery()
            ->with('department')
            ->orderBy('department_id')
            ->orderBy('sort_order')
            ->get();
    }

    public function getByDepartment(int $departmentId): Collection
    {
        return $this->model
            ->newQuery()
            ->where('department_id', $departmentId)
            ->orderBy('sort_order')
            ->get();
    }

    public function createContact(array $data): Model
    {
        return $this->create($data);
    }

    public function updateContact(int $id, array $data): Model
    {
        return $this->update($id, $data);
    }

    public function deleteContact(int $id): bool
    {
        return $this->delete($id);
    }
}
