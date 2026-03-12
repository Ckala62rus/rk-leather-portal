<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Модель полезной ссылки
 *
 * @property int $id
 * @property string $title Название ссылки
 * @property string $url URL ссылки
 * @property int $sort_order Порядок сортировки
 * @property bool $is_active Активна ли ссылка
 */
class UsefulLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
