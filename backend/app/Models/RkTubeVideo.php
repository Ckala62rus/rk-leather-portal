<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Модель видео RkTube
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property int|null $category_id
 * @property int $sort_order
 */
class RkTubeVideo extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(RkTubeCategory::class, 'category_id');
    }

    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(
            RkTubePlaylist::class,
            'rk_tube_playlist_video',
            'video_id',
            'playlist_id'
        )
            ->withPivot('sort_order')
            ->withTimestamps();
    }
}
