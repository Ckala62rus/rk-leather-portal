<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\CompanyServiceInterface;
use App\DTOs\CompanyDTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Админка: CRUD компаний для телефонной книги. */
class CompaniesPageController extends AdminController
{
    public function __construct(
        private readonly CompanyServiceInterface $companyService
    ) {
        parent::__construct();
    }

    public function index(): Response
    {
        return Inertia::render('Admin/Companies/Index', [
            'companies' => $this->companyService->getAll(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $this->companyService->create(CompanyDTO::fromArray($data));
        return redirect()->back();
    }

    public function update(Request $request, int $company): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $this->companyService->update($company, CompanyDTO::fromArray($data));
        return redirect()->back();
    }

    public function destroy(int $company): RedirectResponse
    {
        $this->companyService->delete($company);
        return redirect()->back();
    }
}
