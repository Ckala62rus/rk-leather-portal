<?php

namespace Tests\Unit;

use App\Contracts\UsefulLinkRepositoryInterface;
use App\DTOs\UsefulLinkDTO;
use App\Services\UsefulLinkService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use Tests\TestCase;

class UsefulLinkServiceTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var UsefulLinkRepositoryInterface&MockInterface */
    private $usefulLinkRepository;
    private UsefulLinkService $usefulLinkService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->usefulLinkRepository = Mockery::mock(UsefulLinkRepositoryInterface::class);
        $this->usefulLinkService = new UsefulLinkService($this->usefulLinkRepository);
    }

    public function test_get_all_links(): void
    {
        $collection = new Collection([]);

        $this->usefulLinkRepository
            ->shouldReceive('getAllOrdered')
            ->once()
            ->andReturn($collection);

        $this->assertSame($collection, $this->usefulLinkService->getAll());
    }

    public function test_get_active_links(): void
    {
        $collection = new Collection([]);

        $this->usefulLinkRepository
            ->shouldReceive('getActiveOrdered')
            ->once()
            ->andReturn($collection);

        $this->assertSame($collection, $this->usefulLinkService->getActive());
    }

    public function test_create_link(): void
    {
        $model = Mockery::mock(Model::class);
        $dto = UsefulLinkDTO::fromArray(['title' => 'Link', 'url' => 'https://example.com']);

        $this->usefulLinkRepository
            ->shouldReceive('createLink')
            ->once()
            ->with($dto->toArray())
            ->andReturn($model);

        $this->assertSame($model, $this->usefulLinkService->create($dto));
    }

    public function test_update_link(): void
    {
        $model = Mockery::mock(Model::class);
        $dto = UsefulLinkDTO::fromArray(['title' => 'Updated', 'url' => 'https://example.com']);

        $this->usefulLinkRepository
            ->shouldReceive('updateLink')
            ->once()
            ->with(3, $dto->toArray())
            ->andReturn($model);

        $this->assertSame($model, $this->usefulLinkService->update(3, $dto));
    }

    public function test_delete_link(): void
    {
        $this->usefulLinkRepository
            ->shouldReceive('deleteLink')
            ->once()
            ->with(8)
            ->andReturn(true);

        $this->assertTrue($this->usefulLinkService->delete(8));
    }
}
