<?php

namespace App\Contracts;

use App\Models\Birthday;
use Illuminate\Support\Collection;

/**
 * Интерфейс сервиса дней рождения
 */
interface BirthdayServiceInterface
{
    /**
     * Получить все дни рождения
     *
     * @return Collection
     */
    public function getAll(): Collection;
    /**
     * Получить дни рождения на сегодня
     * 
     * @return Collection
     */
    public function getTodayBirthdays(): Collection;

    /**
     * Получить дни рождения на ближайшие дни
     * 
     * @param int $days
     * @return Collection
     */
    public function getUpcomingBirthdays(int $days = 7): Collection;

    /**
     * Синхронизировать дни рождения из внешнего API
     * 
     * @return void
     */
    public function syncFromApi(): void;

    /**
     * Создать день рождения вручную
     *
     * @param \App\DTOs\BirthdayDTO $dto
     * @return Birthday
     */
    public function createBirthday(\App\DTOs\BirthdayDTO $dto): Birthday;

    public function updateBirthday(int $id, \App\DTOs\BirthdayDTO $dto): Birthday;

    /**
     * Удалить запись дня рождения
     *
     * @param int $id
     * @return bool
     */
    public function deleteBirthday(int $id): bool;
}
