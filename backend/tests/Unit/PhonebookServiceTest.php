<?php

namespace Tests\Unit;

use App\Contracts\PhonebookRepositoryInterface;
use App\DTOs\PhonebookDTO;
use App\Services\PhonebookService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use Tests\TestCase;

class PhonebookServiceTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var PhonebookRepositoryInterface&MockInterface */
    private $phonebookRepository;
    private PhonebookService $phonebookService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->phonebookRepository = Mockery::mock(PhonebookRepositoryInterface::class);
        $this->phonebookService = new PhonebookService($this->phonebookRepository);
    }

    public function test_get_all_phonebook_items(): void
    {
        $collection = new Collection([]);

        $this->phonebookRepository
            ->shouldReceive('getAllOrdered')
            ->once()
            ->andReturn($collection);

        $this->assertSame($collection, $this->phonebookService->getAll());
    }

    public function test_create_phonebook_item(): void
    {
        $model = Mockery::mock(Model::class);
        $dto = PhonebookDTO::fromArray(['full_name' => 'User']);

        $this->phonebookRepository
            ->shouldReceive('createItem')
            ->once()
            ->with($dto->toArray())
            ->andReturn($model);

        $this->assertSame($model, $this->phonebookService->create($dto));
    }

    public function test_update_phonebook_item(): void
    {
        $model = Mockery::mock(Model::class);
        $dto = PhonebookDTO::fromArray(['full_name' => 'User', 'phone' => '123']);

        $this->phonebookRepository
            ->shouldReceive('updateItem')
            ->once()
            ->with(2, $dto->toArray())
            ->andReturn($model);

        $this->assertSame($model, $this->phonebookService->update(2, $dto));
    }

    public function test_delete_phonebook_item(): void
    {
        $this->phonebookRepository
            ->shouldReceive('deleteItem')
            ->once()
            ->with(9)
            ->andReturn(true);

        $this->assertTrue($this->phonebookService->delete(9));
    }

    public function test_get_for_public_with_search(): void
    {
        $collection = new Collection([]);

        $this->phonebookRepository
            ->shouldReceive('getForPublic')
            ->once()
            ->with('Иванов')
            ->andReturn($collection);

        $this->assertSame($collection, $this->phonebookService->getForPublic('Иванов'));
    }

    public function test_get_for_public_without_search(): void
    {
        $collection = new Collection([]);

        $this->phonebookRepository
            ->shouldReceive('getForPublic')
            ->once()
            ->with(null)
            ->andReturn($collection);

        $this->assertSame($collection, $this->phonebookService->getForPublic(null));
    }
}
