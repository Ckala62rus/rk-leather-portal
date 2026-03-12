<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Базовый контроллер для админки
 * 
 * Все контроллеры админки должны наследоваться от этого класса
 * Автоматически проверяет права администратора
 */
abstract class AdminController extends BaseController
{
    /**
     * AdminController constructor.
     * 
     * Проверяет, что пользователь является администратором
     */
    public function __construct()
    {
        $this->middleware(['auth:sanctum', 'check.role:laravel-administrator']);
    }
}
