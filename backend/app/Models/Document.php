<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Модель документа/папки
 * 
 * @property int $id
 * @property string $name Название документа/папки
 * @property string $type Тип: file или folder
 * @property int|null $department_id ID отдела
 * @property int|null $parent_id ID родительской папки
 * @property string|null $description Описание
 */
class Document extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'name',
        'type',
        'department_id',
        'parent_id',
        'description',
        'sort_order',
        'created_by',
    ];

    /**
     * Связь с отделом
     * 
     * @return BelongsTo
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Связь с родительской папкой
     * 
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'parent_id');
    }

    /**
     * Связь с дочерними элементами
     * 
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(Document::class, 'parent_id');
    }

    /**
     * Связь с создателем
     * 
     * @return BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
