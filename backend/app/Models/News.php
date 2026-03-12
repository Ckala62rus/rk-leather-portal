<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Модель новости
 * 
 * @property int $id
 * @property string $title Заголовок новости
 * @property string $content Содержание новости
 * @property int|null $category_id ID категории
 * @property int|null $author_id ID автора
 * @property bool $is_published Опубликована ли новость
 * @property int $views_count Количество просмотров
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class News extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'tags',
        'content',
        'preview_text',
        'category_id',
        'author_id',
        'is_published',
        'published_at',
        'is_important',
        'is_pinned',
        'allow_comments',
        'views_count',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'is_important' => 'boolean',
        'is_pinned' => 'boolean',
        'allow_comments' => 'boolean',
        'views_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Связь с категорией новости
     * 
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(NewsCategory::class, 'category_id');
    }

    /**
     * Связь с автором новости
     * 
     * @return BelongsTo
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Проверить, является ли новость новой (создана сегодня)
     * 
     * @return bool
     */
    public function isNew(): bool
    {
        return $this->created_at->isToday();
    }
}
