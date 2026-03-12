<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Модель группового номера
 *
 * @property int $id
 * @property int|null $company_id
 * @property string $name Название группы
 * @property string $phone Групповой номер
 * @property string|null $description Описание группы
 * @property int $sort_order
 */
class PhonebookGroup extends Model
{
    use HasFactory;

    protected $table = 'phonebook_groups';

    protected $fillable = [
        'company_id',
        'name',
        'phone',
        'description',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Phonebook::class, 'phonebook_group_members', 'group_id', 'phonebook_id')
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }
}
