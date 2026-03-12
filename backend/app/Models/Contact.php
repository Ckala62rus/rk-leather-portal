<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Модель контакта отдела
 * 
 * @property int $id
 * @property int $department_id ID отдела
 * @property string $full_name ФИО сотрудника
 * @property string $position Должность
 * @property string|null $email Электронная почта
 * @property string|null $phone Телефон
 */
class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'full_name',
        'position',
        'email',
        'phone',
        'sort_order',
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
}
