<?php

namespace App\Services;

use App\Contracts\DirectorMessageServiceInterface;
use App\Contracts\DirectorMessageRepositoryInterface;
use App\DTOs\DirectorMessageDTO;
use App\Jobs\SendEmailJob;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

/**
 * Сервисный слой для работы с сообщениями генеральному директору
 */
class DirectorMessageService implements DirectorMessageServiceInterface
{
    public function __construct(
        private readonly DirectorMessageRepositoryInterface $messageRepository
    ) {}

    /**
     * Создать сообщение
     * 
     * @param DirectorMessageDTO $dto DTO с данными сообщения
     * @return Model Созданное сообщение
     */
    public function createMessage(DirectorMessageDTO $dto): Model
    {
        try {
            $data = $dto->toArray();
            $message = $this->messageRepository->createMessage($data);
            
            // Отправляем email через очередь
            SendEmailJob::dispatch([
                'to' => env('DIRECTOR_EMAIL', 'director@portal.local'),
                'subject' => 'Новое сообщение через "Прямую линию"',
                'template' => 'director-message',
                'data' => [
                    'message' => $message,
                ],
            ]);
            
            Log::info('Сообщение директору создано', ['message_id' => $message->id]);
            
            return $message;
        } catch (\Exception $e) {
            Log::error('Ошибка при создании сообщения директору', [
                'error' => $e->getMessage(),
                'dto' => $dto->toArray()
            ]);
            throw $e;
        }
    }

    /**
     * Получить непрочитанные сообщения
     * 
     * @param int $limit Количество на странице
     * @return LengthAwarePaginator
     */
    public function getUnreadMessages(int $limit = 10): LengthAwarePaginator
    {
        return $this->messageRepository->getUnreadMessages($limit);
    }

    /**
     * Отметить сообщение как прочитанное
     * 
     * @param int $id ID сообщения
     * @return Model Обновленное сообщение
     */
    public function markAsRead(int $id): Model
    {
        return $this->messageRepository->markAsRead($id);
    }
}
