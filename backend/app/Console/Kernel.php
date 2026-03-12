<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Синхронизация дней рождений из внешнего API (ежедневно в 2:00)
        $schedule->call(function () {
            app(\App\Services\BirthdayService::class)->syncFromApi();
        })->dailyAt('02:00');

        // Очистка старых просмотров новостей (еженедельно)
        $schedule->command('news:cleanup-views')->weekly();

        // Очистка старых логов (ежемесячно)
        $schedule->command('log:cleanup')->monthly();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
