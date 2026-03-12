<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\RkTubeCategoryServiceInterface;
use App\DTOs\RkTubeCategoryDTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Админка: CRUD категорий RkTube. */
class RkTubeCategoriesPageController extends AdminController
{
    public function __construct(
        private readonly RkTubeCategoryServiceInterface $categoryService
    ) {
        parent::__construct();
    }

    public function index(): Response
    {
        return Inertia::render('Admin/RkTube/CategoriesIndex', [
            'categories' => $this->categoryService->getAllWithCount(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $this->categoryService->create(RkTubeCategoryDTO::fromArray($data));
        return redirect()->back();
    }

    public function update(Request $request, int $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $this->categoryService->update($category, RkTubeCategoryDTO::fromArray($data));
        return redirect()->back();
    }

    public function destroy(int $category): RedirectResponse
    {
        $this->categoryService->delete($category);
        return redirect()->back();
    }
}
