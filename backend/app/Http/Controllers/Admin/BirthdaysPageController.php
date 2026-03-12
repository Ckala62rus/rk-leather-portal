<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\BirthdayServiceInterface;
use App\DTOs\BirthdayDTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BirthdaysPageController extends AdminController
{
    public function __construct(
        private readonly BirthdayServiceInterface $birthdayService
    ) {
        parent::__construct();
    }

    public function index(): Response
    {
        return Inertia::render('Admin/Birthdays/Index', [
            'birthdays' => $this->birthdayService->getAll()->map(function ($birthday) {
                return [
                    'id' => $birthday->id,
                    'full_name' => $birthday->full_name,
                    'department' => $birthday->department,
                    'birthday' => $birthday->birthday->format('Y-m-d'),
                ];
            }),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'birthday' => ['required', 'date'],
        ]);

        $this->birthdayService->createBirthday(BirthdayDTO::fromArray($data));
        return redirect()->back();
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->birthdayService->deleteBirthday($id);

        return redirect()->back();
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'birthday' => ['required', 'date'],
        ]);

        $this->birthdayService->updateBirthday($id, BirthdayDTO::fromArray($data));
        return redirect()->back();
    }
}
