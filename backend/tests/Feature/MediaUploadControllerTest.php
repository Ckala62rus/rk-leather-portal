<?php

namespace Tests\Feature;

use App\Contracts\MediaUploadServiceInterface;
use Illuminate\Http\UploadedFile;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Tests\TestCase;

class MediaUploadControllerTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    public function test_store_returns_payload(): void
    {
        $service = Mockery::mock(MediaUploadServiceInterface::class);
        $service->shouldReceive('upload')
            ->once()
            ->andReturn([
                'url' => 'http://localhost/storage/file.jpg',
                'mime_type' => 'image/jpeg',
                'extension' => 'jpg',
                'name' => 'file',
                'id' => 1,
            ]);

        $this->app->instance(MediaUploadServiceInterface::class, $service);

        $response = $this->withoutMiddleware()->postJson('/admin/uploads', [
            'file' => UploadedFile::fake()->create('file.jpg', 10, 'image/jpeg'),
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'url' => 'http://localhost/storage/file.jpg',
                'mime_type' => 'image/jpeg',
                'extension' => 'jpg',
                'name' => 'file',
                'id' => 1,
            ]);
    }
}
