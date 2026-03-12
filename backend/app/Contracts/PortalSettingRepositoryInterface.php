<?php

namespace App\Contracts;

use App\Models\PortalSetting;

/**
 * Репозиторий настроек портала (лого, фон).
 *
 * Настройки хранятся по ключу (logo, background), медиа — через Spatie MediaLibrary.
 */
interface PortalSettingRepositoryInterface extends BaseRepositoryInterface
{
    /** URL медиа-файла по ключу и коллекции (logo/background). */
    public function getMediaUrlForKey(string $key, string $collection): ?string;

    /** Создать запись по ключу, если её нет. */
    public function firstOrCreateByKey(string $key): PortalSetting;

    public function getByKey(string $key): ?PortalSetting;
}
