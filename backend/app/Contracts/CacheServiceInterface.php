<?php

namespace App\Contracts;

/**
 * Интерфейс сервиса кеширования
 * 
 * Определяет методы для работы с кешем и инвалидацией
 */
interface CacheServiceInterface
{
    /**
     * Кешировать новости
     * 
     * @param string $key Ключ кеша
     * @param callable $callback Функция для получения данных
     * @param int $ttl Время жизни кеша
     * @return mixed
     */
    public function rememberNews(string $key, callable $callback, int $ttl = 1800);

    /**
     * Кешировать дни рождения
     * 
     * @param string $key Ключ кеша
     * @param callable $callback Функция для получения данных
     * @param int $ttl Время жизни кеша
     * @return mixed
     */
    public function rememberBirthdays(string $key, callable $callback, int $ttl = 3600);

    /**
     * Инвалидировать весь кеш новостей
     * 
     * @return void
     */
    public function invalidateNewsCache(): void;

    /**
     * Инвалидировать кеш конкретной новости
     * 
     * @param int $newsId ID новости
     * @return void
     */
    public function invalidateNewsItem(int $newsId): void;

    /**
     * Инвалидировать весь кеш дней рождений
     * 
     * @return void
     */
    public function invalidateBirthdaysCache(): void;

    /**
     * Очистить весь кеш приложения
     * 
     * @return void
     */
    public function flushAll(): void;

    /**
     * Получить статистику кеша
     * 
     * @return array
     */
    public function getCacheStats(): array;
}
