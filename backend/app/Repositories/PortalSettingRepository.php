<?php

namespace App\Repositories;

use App\Contracts\PortalSettingRepositoryInterface;
use App\Models\PortalSetting;

class PortalSettingRepository extends BaseRepository implements PortalSettingRepositoryInterface
{
    public function __construct()
    {
        $this->model = new PortalSetting();
    }

    public function getMediaUrlForKey(string $key, string $collection): ?string
    {
        return PortalSetting::getMediaUrlForKey($key, $collection);
    }

    /** Найти или создать запись по ключу (для загрузки медиа). */
    public function firstOrCreateByKey(string $key): PortalSetting
    {
        return PortalSetting::firstOrCreate(['key' => $key]);
    }

    public function getByKey(string $key): ?PortalSetting
    {
        return $this->model->newQuery()->where('key', $key)->first();
    }
}
