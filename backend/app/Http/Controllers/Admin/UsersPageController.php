<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\DepartmentServiceInterface;
use App\Contracts\UserRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Админка: список пользователей и назначение отдела (права на документы).
 */
class UsersPageController extends AdminController
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly DepartmentServiceInterface $departmentService
    ) {
        parent::__construct();
    }

    public function index(): Response
    {
        $users = $this->userRepository->getAll()
            ->load(['roles', 'department'])
            ->sortBy('name')
            ->values()
            ->map(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'department_id' => $user->department_id,
                'department' => $user->department ? [
                    'id' => $user->department->id,
                    'name' => $user->department->name,
                ] : null,
                'roles' => $user->roles->map(fn ($r) => ['id' => $r->id, 'name' => $r->name, 'slug' => $r->slug])->values()->all(),
            ]);

        $departments = $this->departmentService->getAllDepartments()->map(fn ($d) => [
            'id' => $d->id,
            'name' => $d->name,
        ])->values()->all();

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'departments' => $departments,
        ]);
    }

    /**
     * Обновить отдел пользователя (назначение прав на документы подразделения).
     */
    public function update(Request $request, int $user): RedirectResponse
    {
        $data = $request->validate([
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
        ]);

        $model = $this->userRepository->getById($user);
        if (!$model instanceof \App\Models\User) {
            abort(404);
        }

        $model->department_id = $data['department_id'] ?? null;
        $this->userRepository->save($model);

        return redirect()->back()->with('success', 'Отдел пользователя обновлён');
    }
}
