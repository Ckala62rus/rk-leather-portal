<?php

namespace Tests\Unit;

use App\Contracts\BirthdayRepositoryInterface;
use App\Contracts\CacheServiceInterface;
use App\DTOs\BirthdayDTO;
use App\Models\Birthday;
use App\Services\BirthdayService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use Tests\TestCase;

class BirthdayServiceTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var BirthdayRepositoryInterface&MockInterface */
    private $birthdayRepository;
    /** @var CacheServiceInterface&MockInterface */
    private $cacheService;
    private BirthdayService $birthdayService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->birthdayRepository = Mockery::mock(BirthdayRepositoryInterface::class);
        $this->cacheService = Mockery::mock(CacheServiceInterface::class);
        $this->birthdayService = new BirthdayService($this->birthdayRepository, $this->cacheService);
    }

    public function test_get_all_birthdays(): void
    {
        $items = new EloquentCollection([new Birthday(), new Birthday()]);

        $this->birthdayRepository
            ->shouldReceive('getAllOrdered')
            ->once()
            ->andReturn($items);

        $result = $this->birthdayService->getAll();

        $this->assertSame($items, $result);
    }

    public function test_get_today_birthdays_uses_cache(): void
    {
        $items = new EloquentCollection([new Birthday()]);

        $this->cacheService
            ->shouldReceive('rememberBirthdays')
            ->once()
            ->with('birthdays_today', Mockery::type('callable'), 3600)
            ->andReturnUsing(fn ($key, $callback) => $callback());

        $this->birthdayRepository
            ->shouldReceive('getTodayBirthdays')
            ->once()
            ->andReturn($items);

        $result = $this->birthdayService->getTodayBirthdays();

        $this->assertSame($items, $result);
    }

    public function test_get_upcoming_birthdays_uses_cache(): void
    {
        $items = new EloquentCollection([new Birthday()]);

        $this->cacheService
            ->shouldReceive('rememberBirthdays')
            ->once()
            ->with('birthdays_upcoming_5', Mockery::type('callable'), 3600)
            ->andReturnUsing(fn ($key, $callback) => $callback());

        $this->birthdayRepository
            ->shouldReceive('getUpcomingBirthdays')
            ->once()
            ->with(5)
            ->andReturn($items);

        $result = $this->birthdayService->getUpcomingBirthdays(5);

        $this->assertSame($items, $result);
    }

    public function test_create_birthday_invalidates_cache(): void
    {
        $model = new Birthday();

        $this->birthdayRepository
            ->shouldReceive('createBirthday')
            ->once()
            ->with(Mockery::on(fn ($data) => ($data['is_from_api'] ?? null) === false))
            ->andReturn($model);

        $this->cacheService
            ->shouldReceive('invalidateBirthdaysCache')
            ->once();

        $result = $this->birthdayService->createBirthday(BirthdayDTO::fromArray([
            'full_name' => 'Test User',
            'birthday' => now()->toDateString(),
        ]));

        $this->assertSame($model, $result);
    }

    public function test_update_birthday_invalidates_cache(): void
    {
        $model = new Birthday();

        $dto = BirthdayDTO::fromArray(['full_name' => 'Updated', 'birthday' => '2025-01-01']);

        $this->birthdayRepository
            ->shouldReceive('updateBirthday')
            ->once()
            ->with(10, $dto->toArray())
            ->andReturn($model);

        $this->cacheService
            ->shouldReceive('invalidateBirthdaysCache')
            ->once();

        $result = $this->birthdayService->updateBirthday(10, $dto);

        $this->assertSame($model, $result);
    }

    public function test_delete_birthday_invalidates_cache(): void
    {
        $this->birthdayRepository
            ->shouldReceive('deleteBirthday')
            ->once()
            ->with(12)
            ->andReturn(true);

        $this->cacheService
            ->shouldReceive('invalidateBirthdaysCache')
            ->once();

        $result = $this->birthdayService->deleteBirthday(12);

        $this->assertTrue($result);
    }

    public function test_sync_from_api_invalidates_cache(): void
    {
        $this->cacheService
            ->shouldReceive('invalidateBirthdaysCache')
            ->once();

        $this->birthdayService->syncFromApi();

        $this->assertTrue(true);
    }
}
