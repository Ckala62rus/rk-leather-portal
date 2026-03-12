<?php

namespace Database\Seeders;

use App\Models\Birthday;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BirthdaySeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();

        $items = [
            ['Антонова Ольга Викторовна', $today, 'Служба управления персоналом'],
            ['Беляков Дмитрий Сергеевич', $today, 'Отдел охраны труда'],
            ['Виноградова Елена Петровна', $today, 'Группа делопроизводства'],
            ['Ефремова Марина Викторовна', $today->copy()->addDays(1), 'Отдел управления качеством'],
            ['Кузнецов Павел Андреевич', $today->copy()->addDays(1), 'Отдел информационных технологий'],
            ['Абрамова Елена Александровна', $today->copy()->addDays(2), 'Отдел безопасности'],
            ['Лавренко Руслан Игоревич', $today->copy()->addDays(2), 'Эффективное производство'],
            ['Сидоров Кирилл Юрьевич', $today->copy()->addDays(3), 'ГО и ЧС'],
        ];

        foreach ($items as [$fullName, $birthday, $department]) {
            Birthday::query()->create([
                'full_name' => $fullName,
                'birthday' => $birthday,
                'department' => $department,
                'is_from_api' => false,
            ]);
        }
    }
}
