<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class PortalSetting extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'key',
        'value',
    ];

    public static function getMediaUrlForKey(string $key, string $collection = 'files'): ?string
    {
        if (!Schema::hasTable('portal_settings') || !Schema::hasTable('media')) {
            return null;
        }
        $setting = static::query()->where('key', $key)->first();
        if (!$setting) {
            return null;
        }

        $url = $setting->getFirstMediaUrl($collection);
        return $url !== '' ? $url : null;
    }
}
