<?php

namespace Tests\Unit;

use App\Contracts\DepartmentRepositoryInterface;
use App\Models\Department;
use App\Services\DepartmentService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use Tests\TestCase;

class DepartmentServiceTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var DepartmentRepositoryInterface&MockInterface */
    private $departmentRepository;
    private DepartmentService $departmentService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->departmentRepository = Mockery::mock(DepartmentRepositoryInterface::class);
        $this->departmentService = new DepartmentService($this->departmentRepository);
    }

    public function test_get_all_departments(): void
    {
        $collection = new EloquentCollection([]);

        $this->departmentRepository
            ->shouldReceive('getAllOrdered')
            ->once()
            ->andReturn($collection);

        $this->assertSame($collection, $this->departmentService->getAllDepartments());
    }

    public function test_get_department_by_id(): void
    {
        $department = new Department();

        $this->departmentRepository
            ->shouldReceive('getDepartmentById')
            ->once()
            ->with(2)
            ->andReturn($department);

        $this->assertSame($department, $this->departmentService->getDepartmentById(2));
    }
}
