<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Модель категории видео RkTube
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property int $sort_order
 */
class RkTubeCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function videos(): HasMany
    {
        return $this->hasMany(RkTubeVideo::class, 'category_id')->orderBy('sort_order');
    }

    public function playlists(): HasMany
    {
        return $this->hasMany(RkTubePlaylist::class, 'category_id')->orderBy('sort_order');
    }
}
