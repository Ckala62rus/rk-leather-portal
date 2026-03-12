<?php

use App\Http\Controllers\Admin\NewsAdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Маршруты для административной панели
| Все маршруты требуют авторизации и роли администратора
|
*/

Route::middleware(['auth:sanctum', 'check.role:laravel-administrator'])->prefix('admin')->group(function () {
    // Управление новостями
    Route::apiResource('news', NewsAdminController::class)->whereNumber('news');
    
    // TODO: Добавить остальные ресурсы админки
    // Route::apiResource('documents', DocumentAdminController::class);
    // Route::apiResource('departments', DepartmentAdminController::class);
    // Route::apiResource('contacts', ContactAdminController::class);
    // Route::apiResource('phonebook', PhonebookAdminController::class);
    // Route::apiResource('useful-links', UsefulLinkAdminController::class);
});
