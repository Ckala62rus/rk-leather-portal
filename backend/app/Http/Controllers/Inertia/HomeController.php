<?php

namespace App\Http\Controllers\Inertia;

use App\Http\Controllers\Controller;
use App\Contracts\BirthdayServiceInterface;
use App\Contracts\DepartmentServiceInterface;
use App\Contracts\NewsServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Контроллер для главной страницы через Inertia
 * 
 * Возвращает данные для Vue.js компонента Home.vue
 */
class HomeController extends Controller
{
    public function __construct(
        private readonly NewsServiceInterface $newsService,
        private readonly BirthdayServiceInterface $birthdayService,
        private readonly DepartmentServiceInterface $departmentService
    ) {}

    /**
     * Отобразить главную страницу
     * 
     * @param Request $request
     * @return Response
     */
    public function index(Request $request): Response
    {
        // Получаем последние новости
        $news = $this->newsService->getAllNews(4, null, true);
        
        // Дни рождения: от текущего дня + 5 дней вперёд (включительно)
        $todayBirthdays = $this->birthdayService->getTodayBirthdays();
        $upcomingBirthdays = $this->birthdayService->getUpcomingBirthdays(5);
        $birthdays = $this->formatBirthdays($todayBirthdays, $upcomingBirthdays);
        
        $mediaAvailable = Schema::hasTable('media');

        return Inertia::render('Home', [
            'news' => collect($news->items())->map(function ($item) use ($mediaAvailable) {
                $imageUrl = '';
                if ($mediaAvailable) {
                    $imageUrl = $item->getFirstMediaUrl('preview') ?: $item->getFirstMediaUrl('images');
                }

                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'content' => $item->content,
                    'preview_text' => $item->preview_text,
                    'created_at' => $item->created_at,
                    'published_at' => $item->published_at,
                    'is_new' => $item->created_at?->isToday() ?? false,
                    'is_important' => $item->is_important ?? false,
                    'image' => $imageUrl !== '' ? $imageUrl : '/images/news-placeholder.svg',
                ];
            })->values()->all(),
            'departments' => collect($this->departmentService->getAllDepartments())->map(function ($dept) {
                return [
                    'id' => $dept->id,
                    'name' => $dept->name,
                ];
            })->values()->all(),
            'birthdays' => $birthdays,
        ]);
    }

    /**
     * Форматировать дни рождения для отображения
     * 
     * @param $today
     * @param $upcoming
     * @return array
     */
    private function formatBirthdays($today, $upcoming): array
    {
        $groups = [];
        
        if ($today->count() > 0) {
            $groups[] = [
                'date' => now()->format('Y-m-d'),
                'label' => 'Сегодня',
                'isToday' => true,
                'people' => $today->map(fn($b) => [
                    'id' => $b->id,
                    'full_name' => $b->full_name,
                ])->toArray(),
            ];
        }
        
        $todayMd = now()->format('m-d');
        $grouped = $upcoming->groupBy(function ($birthday) {
            return $birthday->birthday->format('d F');
        });

        $sorted = $grouped->sortBy(fn ($people) => $people->first()->birthday->format('m-d'));
        foreach ($sorted as $date => $people) {
            $md = $people->first()->birthday->format('m-d');
            if ($md === $todayMd) {
                continue;
            }
            $first = $people->first()->birthday;
            $ymd = now()->format('Y') . '-' . $first->format('m-d');
            $groups[] = [
                'date' => $ymd,
                'label' => $date,
                'isToday' => false,
                'people' => $people->map(fn ($b) => [
                    'id' => $b->id,
                    'full_name' => $b->full_name,
                ])->toArray(),
            ];
        }
        
        return $groups;
    }
}
