<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Базовый контроллер для всех API контроллеров
 * 
 * Предоставляет стандартизированный метод response() для единообразных JSON ответов
 * Содержит Swagger аннотации для документации API
 * 
 * @OA\Info(
 *      version="1.0.0",
 *      title="Корпоративный портал API",
 *      description="API для корпоративного портала ГК 'Русская кожа'",
 *      @OA\Contact(
 *          email="admin@portal.local"
 *      ),
 *      @OA\License(
 *          name="MIT",
 *          url="https://opensource.org/licenses/MIT"
 *      )
 * )
 * 
 * @OA\Server(
 *      url="/",
 *      description="API Server (относительно текущего хоста)"
 * )
 * 
 * @OA\SecurityScheme(
 *      securityScheme="bearerAuth",
 *      type="http",
 *      scheme="bearer",
 *      bearerFormat="JWT"
 * )
 */
abstract class BaseController extends Controller
{
    /**
     * Стандартизированный ответ API
     * 
     * Все ответы API должны использовать этот метод для единообразия
     * 
     * @param array $data Данные для возврата
     * @param string $message Сообщение о результате операции
     * @param bool $status Статус операции (true - успех, false - ошибка)
     * @param int $statusCode HTTP статус код
     * @return JsonResponse
     */
    protected function response(
        array $data = [],
        string $message = "",
        bool $status = true,
        int $statusCode = Response::HTTP_OK
    ): JsonResponse {
        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    /**
     * Успешный ответ
     * 
     * @param array $data Данные
     * @param string $message Сообщение
     * @param int $statusCode HTTP статус код
     * @return JsonResponse
     */
    protected function success(
        array $data = [],
        string $message = "Операция выполнена успешно",
        int $statusCode = Response::HTTP_OK
    ): JsonResponse {
        return $this->response($data, $message, true, $statusCode);
    }

    /**
     * Ответ с ошибкой
     * 
     * @param string $message Сообщение об ошибке
     * @param array $data Дополнительные данные об ошибке
     * @param int $statusCode HTTP статус код
     * @return JsonResponse
     */
    protected function error(
        string $message = "Произошла ошибка",
        array $data = [],
        int $statusCode = Response::HTTP_BAD_REQUEST
    ): JsonResponse {
        return $this->response($data, $message, false, $statusCode);
    }
}
