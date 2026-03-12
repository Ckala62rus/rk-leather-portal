<?php

namespace App\Http\Controllers\Api;

use App\Contracts\PhonebookServiceInterface;
use App\Http\Controllers\BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API контроллер телефонной книги
 *
 * @OA\Tag(
 *     name="Phonebook",
 *     description="Телефонная книга — контакты сотрудников"
 * )
 */
class PhonebookController extends BaseController
{
    public function __construct(
        private readonly PhonebookServiceInterface $phonebookService
    ) {}

    /**
     * @OA\Get(
     *     path="/api/v1/phonebook",
     *     summary="Список контактов телефонной книги",
     *     tags={"Phonebook"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="search", in="query", description="Поиск по имени, телефону, email", @OA\Schema(type="string")),
     *     @OA\Parameter(name="company_id", in="query", description="ID компании для фильтрации", @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Список контактов")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $items = $this->phonebookService->getForPublic($request->get('company_id'));
        $search = $request->get('search');
        if ($search) {
            $q = strtolower(trim($search));
            $items = $items->filter(fn ($i) =>
                str_contains(strtolower($i->full_name ?? ''), $q) ||
                str_contains(strtolower($i->phone ?? ''), $q) ||
                str_contains(strtolower($i->mobile ?? ''), $q) ||
                str_contains(strtolower($i->email ?? ''), $q) ||
                str_contains(strtolower($i->position ?? ''), $q)
            )->values();
        }
        $data = $items->map(fn ($i) => [
            'id' => $i->id,
            'full_name' => $i->full_name,
            'position' => $i->position,
            'phone' => $i->phone,
            'mobile' => $i->mobile,
            'email' => $i->email,
            'company_id' => $i->company_id,
            'company' => $i->company ? ['id' => $i->company->id, 'name' => $i->company->name] : null,
        ])->values()->all();

        return $this->success($data);
    }
}
