<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\CompanyServiceInterface;
use App\Contracts\PhonebookServiceInterface;
use App\DTOs\PhonebookDTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Админка: телефонная книга, привязка к компаниям. */
class PhonebookPageController extends AdminController
{
    public function __construct(
        private readonly PhonebookServiceInterface $phonebookService,
        private readonly CompanyServiceInterface $companyService
    ) {
        parent::__construct();
    }

    public function index(): Response
    {
        $items = $this->phonebookService->getAll()->map(function ($i) {
            $a = $i->toArray();
            $a['company_name'] = $i->company?->name ?? '';
            return $a;
        })->values()->all();

        return Inertia::render('Admin/Phonebook/Index', [
            'items' => $items,
            'companies' => $this->companyService->getAll()->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
            ])->values()->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
            'phone' => ['nullable', 'string', 'max:50'],
            'mobile' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);
        $this->phonebookService->create(PhonebookDTO::fromArray($data));
        return redirect()->back();
    }

    public function update(Request $request, int $item): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
            'phone' => ['nullable', 'string', 'max:50'],
            'mobile' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);
        $this->phonebookService->update($item, PhonebookDTO::fromArray($data));
        return redirect()->back();
    }

    public function destroy(int $item): RedirectResponse
    {
        $this->phonebookService->delete($item);

        return redirect()->back();
    }
}
