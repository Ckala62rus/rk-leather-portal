<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Интерфейс репозитория для работы с сообщениями директору
 */
interface DirectorMessageRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Создать сообщение
     * 
     * @param array $data Данные сообщения
     * @return Model Созданное сообщение
     */
    public function createMessage(array $data): Model;

    /**
     * Получить непрочитанные сообщения
     * 
     * @param int $limit Количество на странице
     * @return LengthAwarePaginator
     */
    public function getUnreadMessages(int $limit = 10): LengthAwarePaginator;

    /**
     * Отметить сообщение как прочитанное
     * 
     * @param int $id ID сообщения
     * @return Model Обновленное сообщение
     */
    public function markAsRead(int $id): Model;
}
