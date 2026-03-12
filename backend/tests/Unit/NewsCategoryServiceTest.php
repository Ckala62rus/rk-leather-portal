<?php

namespace Tests\Unit;

use App\Contracts\NewsCategoryRepositoryInterface;
use App\Models\NewsCategory;
use App\Services\NewsCategoryService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use Tests\TestCase;

class NewsCategoryServiceTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var NewsCategoryRepositoryInterface&MockInterface */
    private $newsCategoryRepository;
    private NewsCategoryService $newsCategoryService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->newsCategoryRepository = Mockery::mock(NewsCategoryRepositoryInterface::class);
        $this->newsCategoryService = new NewsCategoryService($this->newsCategoryRepository);
    }

    public function test_get_all_categories_with_count(): void
    {
        $collection = new EloquentCollection([]);

        $this->newsCategoryRepository
            ->shouldReceive('getAllWithCount')
            ->once()
            ->andReturn($collection);

        $this->assertSame($collection, $this->newsCategoryService->getAllCategoriesWithCount());
    }

    public function test_get_category_by_id(): void
    {
        $category = new NewsCategory();

        $this->newsCategoryRepository
            ->shouldReceive('getCategoryById')
            ->once()
            ->with(4)
            ->andReturn($category);

        $this->assertSame($category, $this->newsCategoryService->getCategoryById(4));
    }
}
