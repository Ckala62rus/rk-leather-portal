<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Job для отправки email через очереди
 * 
 * Используется для асинхронной отправки писем через Laravel Horizon
 */
class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Количество попыток выполнения job
     * 
     * @var int
     */
    public $tries = 3;

    /**
     * Таймаут выполнения job в секундах
     * 
     * @var int
     */
    public $timeout = 60;

    /**
     * Create a new job instance.
     * 
     * @param array $emailData Данные для отправки email
     */
    public function __construct(
        public array $emailData
    ) {}

    /**
     * Execute the job.
     * 
     * Отправляет email с указанными данными
     * 
     * @return void
     */
    public function handle(): void
    {
        try {
            // TODO: Реализовать отправку email через Mail facade
            // Пока логируем для отладки
            Log::info('Отправка email', $this->emailData);
            
            // Пример отправки:
            // Mail::to($this->emailData['to'])
            //     ->send(new DirectorMessageMail($this->emailData['data']));
            
        } catch (\Exception $e) {
            Log::error('Ошибка при отправке email', [
                'error' => $e->getMessage(),
                'email_data' => $this->emailData
            ]);
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     * 
     * Вызывается при неудачном выполнении job
     * 
     * @param \Throwable $exception
     * @return void
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Job отправки email завершился с ошибкой', [
            'error' => $exception->getMessage(),
            'email_data' => $this->emailData
        ]);
    }
}
