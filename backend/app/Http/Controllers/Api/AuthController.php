<?php

namespace App\Http\Controllers\Api;

use App\Contracts\LdapServiceInterface;
use App\DTOs\LoginCredentialsDTO;
use App\Http\Controllers\BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Контроллер для авторизации через Active Directory
 * 
 * @OA\Tag(
 *     name="Auth",
 *     description="Авторизация и аутентификация"
 * )
 */
class AuthController extends BaseController
{
    /**
     * @param LdapService $ldapService Сервис для работы с LDAP
     */
    public function __construct(
        private readonly LdapServiceInterface $ldapService
    ) {}

    /**
     * Авторизация пользователя через Active Directory
     * 
     * @OA\Post(
     *     path="/api/auth/login",
     *     summary="Авторизация через AD",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"username", "password"},
     *             @OA\Property(property="username", type="string", example="testuser"),
     *             @OA\Property(property="password", type="string", example="password")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Успешная авторизация"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Неверные учетные данные"
     *     )
     * )
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        try {
            $credentials = LoginCredentialsDTO::fromArray($data);
            $ldapUser = $this->ldapService->authenticate($credentials);

            if (!$ldapUser) {
                return $this->error(
                    'Неверные учетные данные',
                    [],
                    Response::HTTP_UNAUTHORIZED
                );
            }

            // Синхронизируем пользователя в локальную БД
            $user = $this->ldapService->syncUser($ldapUser);

            // Создаем токен для API
            $token = $user->createToken('api-token')->plainTextToken;

            return $this->success([
                'user' => $user->load('roles'),
                'access_token' => $token,
                'token_type' => 'Bearer',
            ], 'Авторизация успешна');
        } catch (\Exception $e) {
            return $this->error(
                'Ошибка при авторизации: ' . $e->getMessage(),
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Получить информацию о текущем пользователе
     * 
     * @OA\Get(
     *     path="/api/v1/auth/me",
     *     summary="Получить информацию о текущем пользователе",
     *     tags={"Auth"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Информация о пользователе"
     *     )
     * )
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('roles');
        
        return $this->success([
            'user' => $user,
        ], 'Информация о пользователе получена');
    }

    /**
     * Выход из системы
     * 
     * @OA\Post(
     *     path="/api/v1/auth/logout",
     *     summary="Выход из системы",
     *     tags={"Auth"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Успешный выход"
     *     )
     * )
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        
        return $this->success([], 'Выход выполнен успешно');
    }
}
