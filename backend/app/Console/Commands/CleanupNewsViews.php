<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Команда для очистки старых записей просмотров новостей
 * 
 * Удаляет записи просмотров старше указанного количества дней
 */
class CleanupNewsViews extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'news:cleanup-views {--days=30 : Количество дней для хранения записей}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Очистить старые записи просмотров новостей';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');
        
        $deleted = DB::table('news_views')
            ->where('viewed_at', '<', now()->subDays($days))
            ->delete();
        
        $this->info("Удалено {$deleted} записей просмотров старше {$days} дней.");
        
        return Command::SUCCESS;
    }
}
