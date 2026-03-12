<?php

namespace Tests\Feature;

use App\Contracts\PortalSettingServiceInterface;
use App\DTOs\PortalSettingsUpdateDTO;
use Illuminate\Http\UploadedFile;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Tests\TestCase;

class PortalSettingsControllerTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    public function test_index_returns_success(): void
    {
        $service = Mockery::mock(PortalSettingServiceInterface::class);
        $service->shouldReceive('getLogoUrl')->once()->andReturn('logo-url');
        $service->shouldReceive('getBackgroundUrl')->once()->andReturn('bg-url');

        $this->app->instance(PortalSettingServiceInterface::class, $service);

        $response = $this->withoutMiddleware()->get('/admin/settings');

        $response->assertStatus(200);
    }

    public function test_update_calls_service(): void
    {
        $service = Mockery::mock(PortalSettingServiceInterface::class);
        $service->shouldReceive('updateSettings')
            ->once()
            ->with(Mockery::type(PortalSettingsUpdateDTO::class));

        $this->app->instance(PortalSettingServiceInterface::class, $service);

        $response = $this->withoutMiddleware()->post('/admin/settings', [
            'logo' => UploadedFile::fake()->image('logo.png'),
            'background' => UploadedFile::fake()->image('background.png'),
        ]);

        $response->assertStatus(302);
    }
}
