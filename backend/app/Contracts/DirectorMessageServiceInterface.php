<?php

namespace App\Contracts;

use App\DTOs\DirectorMessageDTO;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Интерфейс сервиса сообщений директору
 */
interface DirectorMessageServiceInterface
{
    /**
     * Создать сообщение
     * 
     * @param DirectorMessageDTO $dto
     * @return Model
     */
    public function createMessage(DirectorMessageDTO $dto): Model;

    /**
     * Получить непрочитанные сообщения
     * 
     * @param int $limit
     * @return LengthAwarePaginator
     */
    public function getUnreadMessages(int $limit = 10): LengthAwarePaginator;

    /**
     * Отметить сообщение как прочитанное
     * 
     * @param int $id
     * @return Model
     */
    public function markAsRead(int $id): Model;
}
