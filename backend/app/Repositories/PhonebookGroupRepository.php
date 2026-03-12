<?php

namespace App\Repositories;

use App\Contracts\PhonebookGroupRepositoryInterface;
use App\Models\PhonebookGroup;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий групповых номеров. Сортировка по sort_order.
 */
class PhonebookGroupRepository extends BaseRepository implements PhonebookGroupRepositoryInterface
{
    public function __construct()
    {
        $this->model = new PhonebookGroup();
    }

    public function getAllOrdered(): Collection
    {
        return $this->model
            ->newQuery()
            ->orderBy('sort_order')
            ->get();
    }

    public function createGroup(array $data, array $memberIds = []): Model
    {
        $model = $this->create($data);
        if (!empty($memberIds)) {
            $sync = [];
            foreach ($memberIds as $i => $phonebookId) {
                $sync[(int) $phonebookId] = ['sort_order' => $i];
            }
            $model->members()->sync($sync);
        }
        return $model;
    }

    public function updateGroup(int $id, array $data, array $memberIds = []): Model
    {
        $dataForUpdate = $data;
        unset($dataForUpdate['member_ids']);
        $model = $this->update($id, $dataForUpdate);
        if ($memberIds !== []) {
            $sync = [];
            foreach (array_values($memberIds) as $i => $phonebookId) {
                $sync[(int) $phonebookId] = ['sort_order' => $i];
            }
            $model->members()->sync($sync);
        }
        return $model;
    }

    public function deleteGroup(int $id): bool
    {
        return $this->delete($id);
    }
}
