<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\ContactServiceInterface;
use App\Contracts\DepartmentServiceInterface;
use App\DTOs\ContactDTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContactsPageController extends AdminController
{
    public function __construct(
        private readonly ContactServiceInterface $contactService,
        private readonly DepartmentServiceInterface $departmentService
    ) {
        parent::__construct();
    }

    public function index(): Response
    {
        return Inertia::render('Admin/Contacts/Index', [
            'contacts' => $this->contactService->getAll()->map(function ($contact) {
                return [
                    'id' => $contact->id,
                    'full_name' => $contact->full_name,
                    'position' => $contact->position,
                    'email' => $contact->email,
                    'phone' => $contact->phone,
                    'department' => $contact->department?->name,
                    'department_id' => $contact->department_id,
                ];
            }),
            'departments' => $this->departmentService->getAllDepartments()->map(function ($dept) {
                return [
                    'id' => $dept->id,
                    'name' => $dept->name,
                ];
            }),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        $this->contactService->create(ContactDTO::fromArray($data));
        return redirect()->back();
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->contactService->delete($id);

        return redirect()->back();
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        $this->contactService->update($id, ContactDTO::fromArray($data));
        return redirect()->back();
    }
}
