<?php

namespace App\Http\Controllers\Api;

use App\Contracts\CompanyServiceInterface;
use App\Http\Controllers\BaseController;
use Illuminate\Http\JsonResponse;

/**
 * API контроллер компаний
 *
 * @OA\Tag(
 *     name="Companies",
 *     description="Справочник компаний"
 * )
 */
class CompanyController extends BaseController
{
    public function __construct(
        private readonly CompanyServiceInterface $companyService
    ) {}

    /**
     * @OA\Get(
     *     path="/api/v1/companies",
     *     summary="Список компаний",
     *     tags={"Companies"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Список компаний")
     * )
     */
    public function index(): JsonResponse
    {
        $companies = $this->companyService->getAll();
        $data = $companies->map(fn ($c) => [
            'id' => $c->id,
            'name' => $c->name,
        ])->values()->all();

        return $this->success($data);
    }
}
