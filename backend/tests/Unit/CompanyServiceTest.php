<?php

namespace Tests\Unit;

use App\Contracts\CompanyRepositoryInterface;
use App\DTOs\CompanyDTO;
use App\Services\CompanyService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use Tests\TestCase;

class CompanyServiceTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var CompanyRepositoryInterface&MockInterface */
    private $companyRepository;
    private CompanyService $companyService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->companyRepository = Mockery::mock(CompanyRepositoryInterface::class);
        $this->companyService = new CompanyService($this->companyRepository);
    }

    public function test_get_all_companies(): void
    {
        $collection = new Collection([]);

        $this->companyRepository
            ->shouldReceive('getAllOrdered')
            ->once()
            ->andReturn($collection);

        $this->assertSame($collection, $this->companyService->getAll());
    }

    public function test_create_company(): void
    {
        $model = Mockery::mock(Model::class);

        $this->companyRepository
            ->shouldReceive('createItem')
            ->once()
            ->with(['name' => 'Company A', 'sort_order' => 1])
            ->andReturn($model);

        $this->assertSame($model, $this->companyService->create(CompanyDTO::fromArray(['name' => 'Company A', 'sort_order' => 1])));
    }

    public function test_update_company(): void
    {
        $model = Mockery::mock(Model::class);

        $this->companyRepository
            ->shouldReceive('updateItem')
            ->once()
            ->with(5, ['name' => 'Updated Name', 'sort_order' => 0])
            ->andReturn($model);

        $this->assertSame($model, $this->companyService->update(5, CompanyDTO::fromArray(['name' => 'Updated Name'])));
    }

    public function test_delete_company(): void
    {
        $this->companyRepository
            ->shouldReceive('deleteItem')
            ->once()
            ->with(3)
            ->andReturn(true);

        $this->assertTrue($this->companyService->delete(3));
    }
}
