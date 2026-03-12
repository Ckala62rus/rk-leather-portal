<?php

namespace Tests\Unit;

use App\Contracts\PhonebookGroupRepositoryInterface;
use App\DTOs\PhonebookGroupDTO;
use App\Services\PhonebookGroupService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use Tests\TestCase;

class PhonebookGroupServiceTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var PhonebookGroupRepositoryInterface&MockInterface */
    private $phonebookGroupRepository;
    private PhonebookGroupService $phonebookGroupService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->phonebookGroupRepository = Mockery::mock(PhonebookGroupRepositoryInterface::class);
        $this->phonebookGroupService = new PhonebookGroupService($this->phonebookGroupRepository);
    }

    public function test_get_all_groups(): void
    {
        $collection = new Collection([]);

        $this->phonebookGroupRepository
            ->shouldReceive('getAllOrdered')
            ->once()
            ->andReturn($collection);

        $this->assertSame($collection, $this->phonebookGroupService->getAll());
    }

    public function test_create_group(): void
    {
        $model = Mockery::mock(Model::class);
        $dto = PhonebookGroupDTO::fromArray(['name' => 'Group', 'phone' => '123']);

        $this->phonebookGroupRepository
            ->shouldReceive('createGroup')
            ->once()
            ->with(Mockery::on(fn ($arr) => $arr['name'] === 'Group' && $arr['phone'] === '123'), [])
            ->andReturn($model);

        $this->assertSame($model, $this->phonebookGroupService->create($dto));
    }

    public function test_delete_group(): void
    {
        $this->phonebookGroupRepository
            ->shouldReceive('deleteGroup')
            ->once()
            ->with(4)
            ->andReturn(true);

        $this->assertTrue($this->phonebookGroupService->delete(4));
    }
}
