<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Модель дня рождения
 * 
 * @property int $id
 * @property string $full_name ФИО сотрудника
 * @property \Illuminate\Support\Carbon $birthday Дата рождения
 * @property string|null $department Отдел
 * @property bool $is_from_api Получено ли из внешнего API
 */
class Birthday extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'birthday',
        'department',
        'is_from_api',
    ];

    protected $casts = [
        'birthday' => 'date',
        'is_from_api' => 'boolean',
    ];
}
