<?php

namespace Tests\Unit;

use App\Contracts\ContactRepositoryInterface;
use App\DTOs\ContactDTO;
use App\Services\ContactService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use Tests\TestCase;

class ContactServiceTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var ContactRepositoryInterface&MockInterface */
    private $contactRepository;
    private ContactService $contactService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->contactRepository = Mockery::mock(ContactRepositoryInterface::class);
        $this->contactService = new ContactService($this->contactRepository);
    }

    public function test_get_all_contacts(): void
    {
        $collection = new Collection([]);

        $this->contactRepository
            ->shouldReceive('getAllWithDepartment')
            ->once()
            ->andReturn($collection);

        $this->assertSame($collection, $this->contactService->getAll());
    }

    public function test_get_contacts_by_department(): void
    {
        $collection = new Collection([]);

        $this->contactRepository
            ->shouldReceive('getByDepartment')
            ->once()
            ->with(5)
            ->andReturn($collection);

        $this->assertSame($collection, $this->contactService->getByDepartment(5));
    }

    public function test_create_contact(): void
    {
        $model = Mockery::mock(Model::class);
        $dto = ContactDTO::fromArray(['department_id' => 1, 'full_name' => 'Test']);

        $this->contactRepository
            ->shouldReceive('createContact')
            ->once()
            ->with($dto->toArray())
            ->andReturn($model);

        $this->assertSame($model, $this->contactService->create($dto));
    }

    public function test_update_contact(): void
    {
        $model = Mockery::mock(Model::class);
        $dto = ContactDTO::fromArray(['department_id' => 1, 'full_name' => 'Updated']);

        $this->contactRepository
            ->shouldReceive('updateContact')
            ->once()
            ->with(3, $dto->toArray())
            ->andReturn($model);

        $this->assertSame($model, $this->contactService->update(3, $dto));
    }

    public function test_delete_contact(): void
    {
        $this->contactRepository
            ->shouldReceive('deleteContact')
            ->once()
            ->with(7)
            ->andReturn(true);

        $this->assertTrue($this->contactService->delete(7));
    }
}
