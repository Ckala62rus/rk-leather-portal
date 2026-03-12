<?php

namespace Tests\Feature;

use App\Contracts\PortalSettingServiceInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Tests\TestCase;

class AdminDashboardControllerTest extends TestCase
{
    use RefreshDatabase;
    use MockeryPHPUnitIntegration;

    public function test_dashboard_returns_success(): void
    {
        $service = Mockery::mock(PortalSettingServiceInterface::class);
        $service->shouldReceive('getBackgroundUrl')->once()->andReturn('bg-url');
        $service->shouldReceive('getLogoUrl')->never();

        $this->app->instance(PortalSettingServiceInterface::class, $service);

        $response = $this->withoutMiddleware()->get('/admin');

        $response->assertStatus(200);
    }
}
