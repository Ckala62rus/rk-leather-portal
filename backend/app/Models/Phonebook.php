<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Модель телефонного справочника
 *
 * @property int $id
 * @property int|null $company_id
 * @property string $full_name ФИО сотрудника
 * @property string|null $position Должность
 * @property string|null $phone Внутренний телефон
 * @property string|null $mobile Мобильный телефон
 * @property string|null $email Электронная почта
 */
class Phonebook extends Model
{
    use HasFactory;

    protected $table = 'phonebook';

    protected $fillable = [
        'company_id',
        'full_name',
        'position',
        'phone',
        'mobile',
        'email',
        'sort_order',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function phonebookGroups(): BelongsToMany
    {
        return $this->belongsToMany(PhonebookGroup::class, 'phonebook_group_members', 'phonebook_id', 'group_id')
            ->withPivot('sort_order')
            ->withTimestamps();
    }
}
