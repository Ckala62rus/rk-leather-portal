<?php

namespace Tests\Unit;

use App\Contracts\CacheServiceInterface;
use App\Contracts\NewsRepositoryInterface;
use App\DTOs\NewsDTO;
use App\Models\News;
use App\Services\NewsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Tests\TestCase;

/**
 * Unit тесты для NewsService
 * 
 * Тестирует бизнес-логику работы с новостями
 */
class NewsServiceTest extends TestCase
{
    use RefreshDatabase;
    use MockeryPHPUnitIntegration;

    private NewsService $newsService;
    private NewsRepositoryInterface $newsRepository;
    private CacheServiceInterface $cacheService;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->newsRepository = Mockery::mock(NewsRepositoryInterface::class);
        $this->cacheService = Mockery::mock(CacheServiceInterface::class);
        $this->newsService = new NewsService($this->newsRepository, $this->cacheService);
    }

    /**
     * Тест создания новости
     * 
     * @return void
     */
    public function test_create_news(): void
    {
        $dto = NewsDTO::fromArray([
            'title' => 'Тестовая новость',
            'content' => 'Содержание тестовой новости для проверки функционала',
            'is_published' => true,
        ]);

        $newsModel = News::factory()->make([
            'id' => 1,
            'title' => 'Тестовая новость',
            'is_published' => true,
        ]);

        $this->newsRepository
            ->shouldReceive('createNews')
            ->once()
            ->andReturn($newsModel);

        $this->cacheService
            ->shouldReceive('invalidateNewsCache')
            ->once();

        $news = $this->newsService->createNews($dto);

        $this->assertNotNull($news);
        $this->assertEquals('Тестовая новость', $news->title);
        $this->assertTrue($news->is_published);
    }

    /**
     * Тест получения новости по ID
     * 
     * @return void
     */
    public function test_get_news_by_id(): void
    {
        $newsModel = News::factory()->make([
            'id' => 10,
            'title' => 'Тестовая новость',
        ]);

        $this->newsRepository
            ->shouldReceive('getNewsById')
            ->once()
            ->with(10)
            ->andReturn($newsModel);

        $this->cacheService
            ->shouldReceive('rememberNews')
            ->once()
            ->with('news_10', Mockery::type('callable'), 3600)
            ->andReturnUsing(fn ($key, $callback) => $callback());

        // Получаем новость по ID
        $news = $this->newsService->getNewsById(10);

        $this->assertNotNull($news);
        $this->assertEquals($newsModel->id, $news->id);
    }

    /**
     * Тест проверки, является ли новость новой
     * 
     * @return void
     */
    public function test_is_new(): void
    {
        $this->newsRepository
            ->shouldReceive('isNew')
            ->once()
            ->with(25)
            ->andReturn(true);

        $isNew = $this->newsService->isNew(25);

        $this->assertTrue($isNew);
    }
}
