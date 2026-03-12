<?php

use App\Http\Controllers\Api\NewsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Здесь определяются маршруты для API приложения. Эти маршруты загружаются
| RouteServiceProvider в группе с middleware "api".
|
*/

// Публичные маршруты (без авторизации)
Route::prefix('auth')->group(function () {
    Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);
});

// Защищенные маршруты (требуют авторизации)
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    // Авторизация
    Route::prefix('auth')->group(function () {
        Route::get('/me', [\App\Http\Controllers\Api\AuthController::class, 'me']);
        Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);
    });

    // Новости
    Route::apiResource('news', NewsController::class);
    Route::get('/news-categories', [\App\Http\Controllers\Api\NewsCategoryController::class, 'index']);

    // Телефонная книга
    Route::get('/phonebook', [\App\Http\Controllers\Api\PhonebookController::class, 'index']);
    Route::get('/phonebook-groups', [\App\Http\Controllers\Api\PhonebookGroupController::class, 'index']);

    // Компании
    Route::get('/companies', [\App\Http\Controllers\Api\CompanyController::class, 'index']);

    // Полезные ссылки
    Route::get('/useful-links', [\App\Http\Controllers\Api\UsefulLinkController::class, 'index']);

    // RkTube
    Route::get('/rktube/categories', [\App\Http\Controllers\Api\RkTubeController::class, 'categories']);
    Route::get('/rktube/playlists', [\App\Http\Controllers\Api\RkTubeController::class, 'playlists']);
    Route::get('/rktube/playlists/{id}', [\App\Http\Controllers\Api\RkTubeController::class, 'playlist']);

    // Галерея
    Route::get('/gallery', [\App\Http\Controllers\Api\GalleryController::class, 'index']);
    Route::get('/gallery/{id}', [\App\Http\Controllers\Api\GalleryController::class, 'show']);

    // Сообщения директору (анонимная отправка доступна без авторизации)
    Route::post('/director-messages', [\App\Http\Controllers\Api\DirectorMessageController::class, 'store']);

    // Административные маршруты для сообщений директору
    Route::middleware(['check.role:laravel-administrator'])->group(function () {
        Route::get('/director-messages/unread', [\App\Http\Controllers\Api\DirectorMessageController::class, 'unread']);
        Route::put('/director-messages/{id}/read', [\App\Http\Controllers\Api\DirectorMessageController::class, 'markAsRead']);
    });
});
