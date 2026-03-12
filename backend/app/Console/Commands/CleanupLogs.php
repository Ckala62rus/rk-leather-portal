<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Команда для очистки старых логов
 * 
 * Удаляет лог файлы старше указанного количества дней
 */
class CleanupLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'log:cleanup {--days=30 : Количество дней для хранения логов}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Очистить старые лог файлы';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoffDate = now()->subDays($days);
        
        $logPath = storage_path('logs');
        $files = glob($logPath . '/*.log');
        
        $deleted = 0;
        foreach ($files as $file) {
            if (filemtime($file) < $cutoffDate->timestamp) {
                unlink($file);
                $deleted++;
            }
        }
        
        $this->info("Удалено {$deleted} лог файлов старше {$days} дней.");
        
        return Command::SUCCESS;
    }
}
