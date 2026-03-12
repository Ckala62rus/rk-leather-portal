<?php

namespace App\Http\Controllers\Inertia;

use App\Contracts\PhonebookServiceInterface;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

/** Публичная страница /phonebook. Поиск на клиенте (данные приходят все). */
class PhonebookController extends Controller
{
    public function __construct(
        private readonly PhonebookServiceInterface $phonebookService
    ) {}

    public function index(): Response
    {
        $items = $this->phonebookService->getForPublic(null)->map(function ($i) {
            $a = $i->toArray();
            $a['company_name'] = $i->company?->name ?? '';
            return $a;
        })->values()->all();

        return Inertia::render('Phonebook', [
            'items' => $items,
        ]);
    }
}
