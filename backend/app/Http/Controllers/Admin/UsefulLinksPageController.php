<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\UsefulLinkServiceInterface;
use App\DTOs\UsefulLinkDTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class UsefulLinksPageController extends AdminController
{
    public function __construct(
        private readonly UsefulLinkServiceInterface $usefulLinkService
    ) {
        parent::__construct();
    }

    public function index(): Response
    {
        return Inertia::render('Admin/UsefulLinks/Index', [
            'links' => $this->usefulLinkService->getAll(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $data['is_active'] ?? true;

        $this->usefulLinkService->create(UsefulLinkDTO::fromArray($data));

        Cache::forget('inertia_shared_useful_links');

        return redirect()->back();
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->usefulLinkService->delete($id);

        Cache::forget('inertia_shared_useful_links');

        return redirect()->back();
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $this->usefulLinkService->update($id, UsefulLinkDTO::fromArray($data));
        Cache::forget('inertia_shared_useful_links');
        return redirect()->back();
    }
}
