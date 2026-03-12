<?php

namespace Tests\Unit;

use App\Contracts\PortalSettingRepositoryInterface;
use App\DTOs\PortalSettingsUpdateDTO;
use App\Models\PortalSetting;
use App\Services\PortalSettingService;
use Illuminate\Http\UploadedFile;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use Spatie\MediaLibrary\MediaCollections\FileAdder;
use Tests\TestCase;

class PortalSettingServiceTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var PortalSettingRepositoryInterface&MockInterface */
    private $portalSettingRepository;
    private PortalSettingService $portalSettingService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->portalSettingRepository = Mockery::mock(PortalSettingRepositoryInterface::class);
        $this->portalSettingService = new PortalSettingService($this->portalSettingRepository);
    }

    public function test_get_logo_url(): void
    {
        $this->portalSettingRepository
            ->shouldReceive('getMediaUrlForKey')
            ->once()
            ->with('logo', 'logo')
            ->andReturn('logo-url');

        $this->assertSame('logo-url', $this->portalSettingService->getLogoUrl());
    }

    public function test_get_background_url(): void
    {
        $this->portalSettingRepository
            ->shouldReceive('getMediaUrlForKey')
            ->once()
            ->with('background', 'background')
            ->andReturn('bg-url');

        $this->assertSame('bg-url', $this->portalSettingService->getBackgroundUrl());
    }

    public function test_update_settings_updates_logo_and_background(): void
    {
        $logo = UploadedFile::fake()->image('logo.png');
        $background = UploadedFile::fake()->image('background.png');

        $logoSetting = Mockery::mock(PortalSetting::class);
        $logoMediaAdder = Mockery::mock(FileAdder::class);
        $logoSetting->shouldReceive('clearMediaCollection')->once()->with('logo');
        $logoSetting->shouldReceive('addMedia')->once()->with($logo)->andReturn($logoMediaAdder);
        $logoMediaAdder->shouldReceive('toMediaCollection')->once()->with('logo');

        $backgroundSetting = Mockery::mock(PortalSetting::class);
        $backgroundMediaAdder = Mockery::mock(FileAdder::class);
        $backgroundSetting->shouldReceive('clearMediaCollection')->once()->with('background');
        $backgroundSetting->shouldReceive('addMedia')->once()->with($background)->andReturn($backgroundMediaAdder);
        $backgroundMediaAdder->shouldReceive('toMediaCollection')->once()->with('background');

        $this->portalSettingRepository
            ->shouldReceive('firstOrCreateByKey')
            ->once()
            ->with('logo')
            ->andReturn($logoSetting);

        $this->portalSettingRepository
            ->shouldReceive('firstOrCreateByKey')
            ->once()
            ->with('background')
            ->andReturn($backgroundSetting);

        $dto = PortalSettingsUpdateDTO::fromFiles($logo, $background);
        $this->portalSettingService->updateSettings($dto);

        $this->assertTrue(true);
    }

    public function test_delete_logo(): void
    {
        $setting = Mockery::mock(PortalSetting::class);
        $setting->shouldReceive('clearMediaCollection')->once()->with('logo');

        $this->portalSettingRepository
            ->shouldReceive('getByKey')
            ->once()
            ->with('logo')
            ->andReturn($setting);

        $this->portalSettingService->deleteLogo();
    }

    public function test_delete_background(): void
    {
        $setting = Mockery::mock(PortalSetting::class);
        $setting->shouldReceive('clearMediaCollection')->once()->with('background');

        $this->portalSettingRepository
            ->shouldReceive('getByKey')
            ->once()
            ->with('background')
            ->andReturn($setting);

        $this->portalSettingService->deleteBackground();
    }
}
