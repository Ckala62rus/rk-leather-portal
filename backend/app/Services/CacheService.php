<?php

namespace App\Services;

use App\Contracts\CacheServiceInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

/**
 * Сервис для работы с кешированием
 * 
 * Предоставляет методы для кеширования данных и инвалидации кеша
 * Использует теги кеша для группировки связанных данных
 */
class CacheService implements CacheServiceInterface
{
    /**
     * Кешировать новости
     * 
     * @param string $key Ключ кеша
     * @param callable $callback Функция для получения данных
     * @param int $ttl Время жизни кеша в секундах (по умолчанию 30 минут)
     * @return mixed
     */
    public function rememberNews(string $key, callable $callback, int $ttl = 1800)
    {
        return Cache::tags(['news'])->remember($key, $ttl, $callback);
    }

    /**
     * Кешировать дни рождения
     * 
     * @param string $key Ключ кеша
     * @param callable $callback Функция для получения данных
     * @param int $ttl Время жизни кеша в секундах (по умолчанию 1 час)
     * @return mixed
     */
    public function rememberBirthdays(string $key, callable $callback, int $ttl = 3600)
    {
        return Cache::tags(['birthdays'])->remember($key, $ttl, $callback);
    }

    /**
     * Инвалидировать весь кеш новостей
     * 
     * @return void
     */
    public function invalidateNewsCache(): void
    {
        Cache::tags(['news'])->flush();
    }

    /**
     * Инвалидировать кеш конкретной новости
     * 
     * @param int $newsId ID новости
     * @return void
     */
    public function invalidateNewsItem(int $newsId): void
    {
        Cache::tags(['news'])->forget("news_{$newsId}");
        Cache::tags(['news'])->forget("news_list_*"); // Инвалидируем все списки
    }

    /**
     * Инвалидировать весь кеш дней рождений
     * 
     * @return void
     */
    public function invalidateBirthdaysCache(): void
    {
        Cache::tags(['birthdays'])->flush();
    }

    /**
     * Очистить весь кеш приложения
     * 
     * @return void
     */
    public function flushAll(): void
    {
        Cache::flush();
    }

    /**
     * Получить статистику кеша Redis
     * 
     * @return array
     */
    public function getCacheStats(): array
    {
        try {
            $redis = Redis::connection();
            $info = $redis->info('stats');
            
            return [
                'hits' => $info['keyspace_hits'] ?? 0,
                'misses' => $info['keyspace_misses'] ?? 0,
                'keys' => $redis->dbsize(),
            ];
        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage(),
            ];
        }
    }
}
