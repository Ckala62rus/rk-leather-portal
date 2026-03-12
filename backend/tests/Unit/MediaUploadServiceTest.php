<?php

namespace Tests\Unit;

use App\Contracts\MediaUploadRepositoryInterface;
use App\DTOs\MediaUploadDTO;
use App\Models\MediaUpload;
use App\Services\MediaUploadService;
use Illuminate\Http\UploadedFile;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use Spatie\MediaLibrary\MediaCollections\FileAdder;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Tests\TestCase;

class MediaUploadServiceTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var MediaUploadRepositoryInterface&MockInterface */
    private $mediaUploadRepository;
    private MediaUploadService $mediaUploadService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mediaUploadRepository = Mockery::mock(MediaUploadRepositoryInterface::class);
        $this->mediaUploadService = new MediaUploadService($this->mediaUploadRepository);
    }

    public function test_upload_returns_payload(): void
    {
        $file = UploadedFile::fake()->create('image.png', 10, 'image/png');

        $upload = Mockery::mock(MediaUpload::class);
        $mediaAdder = Mockery::mock(FileAdder::class);
        $media = Mockery::mock(Media::class)->makePartial();
        $media->shouldReceive('getUrl')->andReturn('http://localhost/storage/image.png');
        $media->shouldReceive('getAttribute')->andReturnUsing(
            fn ($k) => match ($k) {
                'mime_type' => 'image/png',
                'extension' => 'png',
                'name' => 'image',
                'id' => 123,
                default => null,
            }
        );

        $upload
            ->shouldReceive('addMedia')
            ->once()
            ->with($file)
            ->andReturn($mediaAdder);

        $mediaAdder
            ->shouldReceive('toMediaCollection')
            ->once()
            ->with('uploads')
            ->andReturn($media);

        $this->mediaUploadRepository
            ->shouldReceive('createUpload')
            ->once()
            ->with(['user_id' => null])
            ->andReturn($upload);

        $dto = MediaUploadDTO::fromUpload($file, null);
        $result = $this->mediaUploadService->upload($dto);

        $this->assertSame('http://localhost/storage/image.png', $result['url']);
        $this->assertSame('image/png', $result['mime_type']);
        $this->assertSame('png', $result['extension']);
        $this->assertSame('image', $result['name']);
        $this->assertSame(123, $result['id']);
    }
}
