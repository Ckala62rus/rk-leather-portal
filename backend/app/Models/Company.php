<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Модель компании (для телефонной книги)
 *
 * @property int $id
 * @property string $name
 * @property int $sort_order
 */
class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sort_order',
    ];

    public function phonebookItems(): HasMany
    {
        return $this->hasMany(Phonebook::class, 'company_id');
    }

    public function phonebookGroups(): HasMany
    {
        return $this->hasMany(PhonebookGroup::class, 'company_id');
    }
}
