<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Модель сообщения генеральному директору
 * 
 * @property int $id
 * @property string $topic Тема сообщения
 * @property string $message Текст сообщения
 * @property string|null $name Имя отправителя
 * @property string|null $phone Телефон
 * @property string|null $email Email
 * @property string|null $ip_address IP адрес
 * @property bool $is_read Прочитано ли сообщение
 * @property \Illuminate\Support\Carbon|null $read_at Дата прочтения
 */
class DirectorMessage extends Model
{
    use HasFactory;

    protected $table = 'director_messages';

    protected $fillable = [
        'topic',
        'message',
        'name',
        'phone',
        'email',
        'ip_address',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];
}
