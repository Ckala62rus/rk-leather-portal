<?php

namespace App\Services;

use App\Contracts\BirthdayRepositoryInterface;
use App\Contracts\BirthdayServiceInterface;
use App\Contracts\CacheServiceInterface;
use App\DTOs\BirthdayDTO;
use App\Models\Birthday;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

/**
 * Сервисный слой для работы с днями рождения
 * 
 * Обеспечивает кеширование дней рождений и синхронизацию с внешним API
 */
class BirthdayService implements BirthdayServiceInterface
{
    public function __construct(
        private readonly BirthdayRepositoryInterface $birthdayRepository,
        private readonly CacheServiceInterface $cacheService
    ) {}

    /**
     * Получить все дни рождения
     *
     * @return Collection
     */
    public function getAll(): Collection
    {
        return $this->birthdayRepository->getAllOrdered();
    }

    /**
     * Получить дни рождения на сегодня
     * 
     * @return Collection
     */
    public function getTodayBirthdays(): Collection
    {
        $cacheKey = 'birthdays_today';
        
        return $this->cacheService->rememberBirthdays($cacheKey, function () {
            return $this->birthdayRepository->getTodayBirthdays();
        }, 3600);
    }

    /**
     * Получить дни рождения на ближайшие дни
     * 
     * @param int $days Количество дней вперед
     * @return Collection
     */
    public function getUpcomingBirthdays(int $days = 7): Collection
    {
        $cacheKey = "birthdays_upcoming_{$days}";
        
        return $this->cacheService->rememberBirthdays($cacheKey, function () use ($days) {
            return $this->birthdayRepository->getUpcomingBirthdays($days);
        }, 3600);
    }

    /**
     * Синхронизировать дни рождения из внешнего SOAP API
     * 
     * @return void
     */
    public function syncFromApi(): void
    {
        // TODO: Реализовать синхронизацию с SOAP API когда будет доступно
        Log::info('Синхронизация дней рождений из API');
        
        // После синхронизации инвалидируем кеш
        $this->cacheService->invalidateBirthdaysCache();
    }

    /**
     * Создать день рождения вручную
     *
     * @param BirthdayDTO $dto
     * @return Birthday
     */
    public function createBirthday(BirthdayDTO $dto): Birthday
    {
        $data = $dto->toArray();
        $data['is_from_api'] = false;
        $birthday = $this->birthdayRepository->createBirthday($data);
        $this->cacheService->invalidateBirthdaysCache();

        return $birthday;
    }

    /**
     * Обновить запись дня рождения
     */
    public function updateBirthday(int $id, BirthdayDTO $dto): Birthday
    {
        $birthday = $this->birthdayRepository->updateBirthday($id, $dto->toArray());
        $this->cacheService->invalidateBirthdaysCache();

        return $birthday;
    }

    /**
     * Удалить запись дня рождения
     *
     * @param int $id
     * @return bool
     */
    public function deleteBirthday(int $id): bool
    {
        $deleted = $this->birthdayRepository->deleteBirthday($id);
        $this->cacheService->invalidateBirthdaysCache();

        return (bool) $deleted;
    }
}
