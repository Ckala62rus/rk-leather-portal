<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\CompanyServiceInterface;
use App\Contracts\PhonebookGroupServiceInterface;
use App\Contracts\PhonebookServiceInterface;
use App\DTOs\PhonebookGroupDTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PhonebookGroupPageController extends AdminController
{
    public function __construct(
        private readonly PhonebookGroupServiceInterface $groupService,
        private readonly CompanyServiceInterface $companyService,
        private readonly PhonebookServiceInterface $phonebookService
    ) {
        parent::__construct();
    }

    public function index(): Response
    {
        $groups = $this->groupService->getAll()->load(['company', 'members']);
        $groupsData = $groups->map(function ($g) {
            return [
                'id' => $g->id,
                'name' => $g->name,
                'phone' => $g->phone,
                'description' => $g->description,
                'sort_order' => $g->sort_order,
                'company_id' => $g->company_id,
                'company' => $g->company ? ['id' => $g->company->id, 'name' => $g->company->name] : null,
                'members' => $g->members->map(fn ($m) => [
                    'id' => $m->id,
                    'full_name' => $m->full_name,
                    'position' => $m->position,
                    'phone' => $m->phone,
                ])->values()->all(),
                'member_ids' => $g->members->pluck('id')->values()->all(),
            ];
        })->values()->all();

        return Inertia::render('Admin/PhonebookGroup/Index', [
            'groups' => $groupsData,
            'companies' => $this->companyService->getAll()->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
            ])->values()->all(),
            'phonebookItems' => $this->phonebookService->getAll()->map(fn ($p) => [
                'id' => $p->id,
                'full_name' => $p->full_name,
                'position' => $p->position,
                'phone' => $p->phone,
                'company_id' => $p->company_id,
            ])->values()->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer', 'exists:phonebook,id'],
        ]);
        $this->groupService->create(PhonebookGroupDTO::fromArray($data));
        return redirect()->back();
    }

    public function update(Request $request, int $group): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer', 'exists:phonebook,id'],
        ]);
        $this->groupService->update($group, PhonebookGroupDTO::fromArray($data));
        return redirect()->back();
    }

    public function destroy(int $group): RedirectResponse
    {
        $this->groupService->delete($group);
        return redirect()->back();
    }
}
