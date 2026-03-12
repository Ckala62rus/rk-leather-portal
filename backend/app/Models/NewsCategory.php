<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Модель категории новостей
 * 
 * @property int $id
 * @property string $name Название категории
 * @property string|null $slug URL-дружественное имя
 * @property string|null $description Описание категории
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class NewsCategory extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    /**
     * Связь с новостями
     * 
     * @return HasMany
     */
    public function news(): HasMany
    {
        return $this->hasMany(News::class, 'category_id');
    }
}
