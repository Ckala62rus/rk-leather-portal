<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $categoryId = NewsCategory::query()->value('id');
        $now = Carbon::now();

        $items = [
            [
                'title' => 'Детский отдых 2026 год',
                'content' => 'Уважаемые коллеги! Сообщаем Вам, что стартовала кампания по организации летнего детского отдыха для работников предприятия. Подробная информация и порядок оформления заявок будут опубликованы дополнительно.',
                'created_at' => $now->copy()->subDays(1),
            ],
            [
                'title' => 'Результаты аудита ISO 9001:2015',
                'content' => 'Успешно завершен очередной надзорный аудит системы менеджмента качества по стандарту ISO 9001:2015. Аудиторы отметили высокий уровень организации процессов и командную работу.',
                'created_at' => $now->copy()->subDays(12),
            ],
            [
                'title' => '«Коробка храбрости»',
                'content' => 'Приглашаем всех сотрудников принять участие в благотворительной акции «Коробка храбрости». Собранные игрушки будут переданы детям, находящимся на лечении. Спасибо за участие!',
                'created_at' => $now->copy()->subDays(22),
            ],
            [
                'title' => 'Итоги конкурса профессионального мастерства',
                'content' => 'Подведены итоги ежегодного конкурса профессионального мастерства среди работников производственных подразделений. Поздравляем победителей и благодарим всех участников!',
                'created_at' => $now->copy()->subDays(30),
            ],
        ];

        foreach ($items as $item) {
            News::query()->create([
                'title' => $item['title'],
                'content' => $item['content'],
                'category_id' => $categoryId,
                'author_id' => null,
                'is_published' => true,
                'views_count' => 0,
                'created_at' => $item['created_at'],
                'updated_at' => $item['created_at'],
            ]);
        }
    }
}
