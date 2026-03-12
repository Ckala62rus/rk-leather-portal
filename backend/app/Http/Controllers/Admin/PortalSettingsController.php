<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\PortalSettingServiceInterface;
use App\DTOs\PortalSettingsUpdateDTO;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class PortalSettingsController extends Controller
{
    public function __construct(
        private readonly PortalSettingServiceInterface $portalSettingService
    ) {}

    public function index(): Response
    {
        return Inertia::render('Admin/Settings', [
            'logo' => $this->portalSettingService->getLogoUrl(),
            'background' => $this->portalSettingService->getBackgroundUrl(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'logo' => ['nullable', 'image', 'max:5120'],
            'background' => ['nullable', 'image', 'max:10240'],
        ]);

        $dto = PortalSettingsUpdateDTO::fromFiles(
            $request->file('logo'),
            $request->file('background')
        );
        $this->portalSettingService->updateSettings($dto);

        Cache::forget('inertia_shared_portal');

        return redirect()->back();
    }

    public function deleteLogo(): RedirectResponse
    {
        $this->portalSettingService->deleteLogo();
        Cache::forget('inertia_shared_portal');
        return redirect()->back();
    }

    public function deleteBackground(): RedirectResponse
    {
        $this->portalSettingService->deleteBackground();
        Cache::forget('inertia_shared_portal');
        return redirect()->back();
    }
}
