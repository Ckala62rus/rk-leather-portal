<?php

namespace App\Services;

use App\Contracts\PortalSettingRepositoryInterface;
use App\Contracts\PortalSettingServiceInterface;
use App\DTOs\PortalSettingsUpdateDTO;

class PortalSettingService implements PortalSettingServiceInterface
{
    public function __construct(
        private readonly PortalSettingRepositoryInterface $portalSettingRepository
    ) {}

    public function getLogoUrl(): ?string
    {
        return $this->portalSettingRepository->getMediaUrlForKey('logo', 'logo');
    }

    public function getBackgroundUrl(): ?string
    {
        return $this->portalSettingRepository->getMediaUrlForKey('background', 'background');
    }

    /** Заменить лого и/или фон. null в DTO — не менять. */
    public function updateSettings(PortalSettingsUpdateDTO $dto): void
    {
        if ($dto->logo) {
            $setting = $this->portalSettingRepository->firstOrCreateByKey('logo');
            $setting->clearMediaCollection('logo');
            $setting->addMedia($dto->logo)->toMediaCollection('logo');
        }

        if ($dto->background) {
            $setting = $this->portalSettingRepository->firstOrCreateByKey('background');
            $setting->clearMediaCollection('background');
            $setting->addMedia($dto->background)->toMediaCollection('background');
        }
    }

    public function deleteLogo(): void
    {
        $setting = $this->portalSettingRepository->getByKey('logo');
        if ($setting) {
            $setting->clearMediaCollection('logo');
        }
    }

    public function deleteBackground(): void
    {
        $setting = $this->portalSettingRepository->getByKey('background');
        if ($setting) {
            $setting->clearMediaCollection('background');
        }
    }
}
