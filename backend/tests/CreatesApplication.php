<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        // Удаляем кеш конфигурации перед тестами — иначе при config:cache Laravel
        // использует закешированную БД (portal_db) и тесты стирают данные сайта
        $configCache = __DIR__.'/../bootstrap/cache/config.php';
        if (file_exists($configCache)) {
            @unlink($configCache);
        }

        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        // Принудительно используем portal_test: .env и Docker могут перезаписать phpunit.xml
        config(['database.connections.pgsql.database' => 'portal_test']);

        return $app;
    }
}
