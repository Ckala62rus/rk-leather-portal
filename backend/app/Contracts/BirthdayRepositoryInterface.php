<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий дней рождения (виджет на главной).
 */
interface BirthdayRepositoryInterface extends BaseRepositoryInterface
{
    public function getAllOrdered(): Collection;

    /** Дни рождения на сегодня (по месяцу и дню). */
    public function getTodayBirthdays(): Collection;

    /** Ближайшие дни рождения: сегодня + $days дней (включительно). */
    public function getUpcomingBirthdays(int $days): Collection;

    public function createBirthday(array $data): Model;

    public function updateBirthday(int $id, array $data): Model;

    public function deleteBirthday(int $id): bool;
}
