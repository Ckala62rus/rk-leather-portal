<?php

namespace App\Http\Controllers\Api;

use App\DTOs\DirectorMessageDTO;
use App\Http\Controllers\BaseController;
use App\Http\Requests\DirectorMessage\StoreDirectorMessageRequest;
use App\Contracts\DirectorMessageServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Контроллер API для работы с сообщениями генеральному директору
 * 
 * @OA\Tag(
 *     name="Director Messages",
 *     description="Сообщения генеральному директору"
 * )
 */
class DirectorMessageController extends BaseController
{
    public function __construct(
        private readonly DirectorMessageServiceInterface $messageService
    ) {}

    /**
     * Отправить сообщение директору (анонимно)
     * 
     * @OA\Post(
     *     path="/api/v1/director-messages",
     *     summary="Отправить сообщение директору",
     *     tags={"Director Messages"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"topic", "message"},
     *             @OA\Property(property="topic", type="string", example="suggestion"),
     *             @OA\Property(property="message", type="string", example="Текст сообщения"),
     *             @OA\Property(property="name", type="string", example="Иван Иванов"),
     *             @OA\Property(property="phone", type="string", example="+7 (123) 456-78-90"),
     *             @OA\Property(property="email", type="string", example="user@example.com")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Сообщение успешно отправлено"
     *     )
     * )
     * 
     * @param StoreDirectorMessageRequest $request
     * @return JsonResponse
     */
    public function store(StoreDirectorMessageRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $data['ip_address'] = $request->ip();
            
            $dto = DirectorMessageDTO::fromArray($data);
            $message = $this->messageService->createMessage($dto);
            
            return $this->success(
                ['message' => $message],
                'Ваше сообщение успешно отправлено. Спасибо за обратную связь!',
                Response::HTTP_CREATED
            );
        } catch (\Exception $e) {
            return $this->error('Ошибка при отправке сообщения: ' . $e->getMessage());
        }
    }

    /**
     * Получить непрочитанные сообщения (только для администраторов)
     * 
     * @OA\Get(
     *     path="/api/v1/director-messages/unread",
     *     summary="Получить непрочитанные сообщения",
     *     tags={"Director Messages"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Список непрочитанных сообщений"
     *     )
     * )
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function unread(Request $request): JsonResponse
    {
        try {
            $limit = $request->get('limit', 10);
            $messages = $this->messageService->getUnreadMessages($limit);
            
            return $this->success([
                'messages' => $messages->items(),
                'pagination' => [
                    'current_page' => $messages->currentPage(),
                    'last_page' => $messages->lastPage(),
                    'per_page' => $messages->perPage(),
                    'total' => $messages->total(),
                ]
            ], 'Непрочитанные сообщения получены');
        } catch (\Exception $e) {
            return $this->error('Ошибка при получении сообщений: ' . $e->getMessage());
        }
    }

    /**
     * Отметить сообщение как прочитанное
     * 
     * @OA\Put(
     *     path="/api/v1/director-messages/{id}/read",
     *     summary="Отметить сообщение как прочитанное",
     *     tags={"Director Messages"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Сообщение отмечено как прочитанное"
     *     )
     * )
     * 
     * @param int $id ID сообщения
     * @return JsonResponse
     */
    public function markAsRead(int $id): JsonResponse
    {
        try {
            $message = $this->messageService->markAsRead($id);
            
            return $this->success(
                ['message' => $message],
                'Сообщение отмечено как прочитанное'
            );
        } catch (\Exception $e) {
            return $this->error('Ошибка при обновлении сообщения: ' . $e->getMessage());
        }
    }
}
