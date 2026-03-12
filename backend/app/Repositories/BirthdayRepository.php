<?php

namespace App\Repositories;

use App\Contracts\BirthdayRepositoryInterface;
use App\Models\Birthday;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий дней рождения (виджет на главной).
 *
 * Фильтрация по месяцу/дню, поддержка перехода через год (29 янв — 3 фев).
 */
class BirthdayRepository extends BaseRepository implements BirthdayRepositoryInterface
{
    public function __construct()
    {
        $this->model = new Birthday();
    }

    public function getAllOrdered(): Collection
    {
        return $this->model
            ->newQuery()
            ->orderByRaw('EXTRACT(MONTH FROM birthday), EXTRACT(DAY FROM birthday)')
            ->get();
    }

    public function getTodayBirthdays(): Collection
    {
        return $this->model
            ->newQuery()
            ->whereDay('birthday', now()->day)
            ->whereMonth('birthday', now()->month)
            ->orderBy('full_name')
            ->get();
    }

    public function getUpcomingBirthdays(int $days): Collection
    {
        return $this->getBirthdaysFromTodayThroughDays($days);
    }

    /**
     * Дни рождения в диапазоне [сегодня, сегодня + $days] включительно.
     * Учитывает переход через месяц/год (например, 29 янв — 3 фев).
     */
    public function getBirthdaysFromTodayThroughDays(int $days): Collection
    {
        $today = now()->startOfDay();
        $end = $today->copy()->addDays($days);
        $allowed = [];
        for ($d = $today->copy(); $d->lte($end); $d->addDay()) {
            $allowed[$d->format('m-d')] = true;
        }

        return $this->model
            ->newQuery()
            ->get()
            ->filter(fn ($b) => isset($allowed[$b->birthday->format('m-d')]))
            ->sortBy(fn ($b) => $b->birthday->format('m-d'))
            ->values();
    }

    public function createBirthday(array $data): Model
    {
        return $this->create($data);
    }

    public function updateBirthday(int $id, array $data): Model
    {
        return $this->update($id, $data);
    }

    public function deleteBirthday(int $id): bool
    {
        return $this->delete($id);
    }
}
