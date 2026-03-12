<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Models\PhonebookGroup;
use Illuminate\Http\JsonResponse;

/**
 * API контроллер групповых номеров
 *
 * @OA\Tag(
 *     name="Phonebook Groups",
 *     description="Групповые номера телефонов с переадресацией"
 * )
 */
class PhonebookGroupController extends BaseController
{
    /**
     * @OA\Get(
     *     path="/api/v1/phonebook-groups",
     *     summary="Список групповых номеров",
     *     tags={"Phonebook Groups"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Список групп с участниками"
     *     )
     * )
     */
    public function index(): JsonResponse
    {
        $groups = PhonebookGroup::with(['company', 'members'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $data = $groups->map(fn ($g) => [
            'id' => $g->id,
            'name' => $g->name,
            'phone' => $g->phone,
            'description' => $g->description,
            'company' => $g->company ? ['id' => $g->company->id, 'name' => $g->company->name] : null,
            'members' => $g->members->map(fn ($m) => [
                'id' => $m->id,
                'position' => $m->position,
                'phone' => $m->phone,
                'full_name' => $m->full_name,
            ])->values()->all(),
        ])->values()->all();

        return $this->success($data);
    }
}
