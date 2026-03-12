<?php

namespace App\Repositories;

use App\Contracts\DirectorMessageRepositoryInterface;
use App\Models\DirectorMessage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Репозиторий для работы с сообщениями генеральному директору
 */
class DirectorMessageRepository extends BaseRepository implements DirectorMessageRepositoryInterface
{
    public function __construct()
    {
        $this->model = new DirectorMessage();
    }

    public function createMessage(array $data): Model
    {
        return $this->create($data);
    }

    public function getUnreadMessages(int $limit = 10): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->paginate(perPage: $limit);
    }

    public function markAsRead(int $id): Model
    {
        return $this->update($id, [
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    // Реализация методов из BaseRepositoryInterface
    public function create(array $data): Model
    {
        return parent::create($data);
    }

    public function getById(int $id): ?Model
    {
        return parent::getById($id);
    }

    public function update(int $id, array $data): Model
    {
        return parent::update($id, $data);
    }

    public function delete(int $id): bool
    {
        return parent::delete($id);
    }

    public function getAll(): Collection
    {
        return parent::getAll();
    }

    public function getAllWithPagination(int $limit): LengthAwarePaginator
    {
        return parent::getAllWithPagination($limit);
    }
}
