<?php

use Illuminate\Support\Facades\Route;

// Inertia маршруты для фронтенда
Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'show'])->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::get('/', [\App\Http\Controllers\Inertia\HomeController::class, 'index'])->name('home');
Route::get('/news', [\App\Http\Controllers\Inertia\NewsController::class, 'index'])->name('news.index');
Route::get('/news/{id}', [\App\Http\Controllers\Inertia\NewsController::class, 'show'])->name('news.show');
Route::get('/director-line', [\App\Http\Controllers\Inertia\DirectorLineController::class, 'index'])->name('director-line');
Route::post('/director-line', [\App\Http\Controllers\Inertia\DirectorLineController::class, 'store'])->name('director-line.store');
Route::get('/contacts', [\App\Http\Controllers\Inertia\ContactsController::class, 'index'])->name('contacts');
Route::get('/documents', [\App\Http\Controllers\Inertia\DocumentsController::class, 'index'])->name('documents');
Route::get('/documents/files', [\App\Http\Controllers\Inertia\DocumentsController::class, 'files'])->name('documents.files');
Route::get('/phonebook', [\App\Http\Controllers\Inertia\PhonebookController::class, 'index'])->name('phonebook');
Route::get('/phonebook-group', [\App\Http\Controllers\Inertia\PhonebookGroupController::class, 'index'])->name('phonebook-group');
Route::get('/rktube', [\App\Http\Controllers\Inertia\RkTubeController::class, 'index'])->name('rktube.index');
Route::get('/rktube/playlist/{playlist}', [\App\Http\Controllers\Inertia\RkTubeController::class, 'playlist'])->name('rktube.playlist');
Route::get('/gallery', [\App\Http\Controllers\Inertia\GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{id}', [\App\Http\Controllers\Inertia\GalleryController::class, 'show'])->name('gallery.show');
Route::get('/profile', [\App\Http\Controllers\Inertia\ProfileController::class, 'show'])->name('profile');

// Подключаем маршруты админки
require __DIR__.'/admin.php';

// Админка (Inertia страницы)
Route::middleware(['auth', 'check.role:laravel-administrator'])->prefix('admin')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/news', [\App\Http\Controllers\Admin\NewsPageController::class, 'index'])->name('admin.news.index');
    Route::get('/news/create', [\App\Http\Controllers\Admin\NewsPageController::class, 'create'])->name('admin.news.create');
    Route::post('/news', [\App\Http\Controllers\Admin\NewsPageController::class, 'store'])->name('admin.news.store');
    Route::get('/news/{news}/edit', [\App\Http\Controllers\Admin\NewsPageController::class, 'edit'])->name('admin.news.edit');
    Route::put('/news/{news}', [\App\Http\Controllers\Admin\NewsPageController::class, 'update'])->name('admin.news.update');
    Route::delete('/news/{news}', [\App\Http\Controllers\Admin\NewsPageController::class, 'destroy'])->name('admin.news.destroy');
    Route::post('/uploads', [\App\Http\Controllers\Admin\MediaUploadController::class, 'store'])->name('admin.uploads');
    Route::get('/settings', [\App\Http\Controllers\Admin\PortalSettingsController::class, 'index'])->name('admin.settings');
    Route::post('/settings', [\App\Http\Controllers\Admin\PortalSettingsController::class, 'update'])->name('admin.settings.update');
    Route::delete('/settings/logo', [\App\Http\Controllers\Admin\PortalSettingsController::class, 'deleteLogo'])->name('admin.settings.delete-logo');
    Route::delete('/settings/background', [\App\Http\Controllers\Admin\PortalSettingsController::class, 'deleteBackground'])->name('admin.settings.delete-background');
    Route::get('/contacts', [\App\Http\Controllers\Admin\ContactsPageController::class, 'index'])->name('admin.contacts.index');
    Route::post('/contacts', [\App\Http\Controllers\Admin\ContactsPageController::class, 'store'])->name('admin.contacts.store');
    Route::put('/contacts/{contact}', [\App\Http\Controllers\Admin\ContactsPageController::class, 'update'])->name('admin.contacts.update');
    Route::delete('/contacts/{contact}', [\App\Http\Controllers\Admin\ContactsPageController::class, 'destroy'])->name('admin.contacts.destroy');
    Route::get('/birthdays', [\App\Http\Controllers\Admin\BirthdaysPageController::class, 'index'])->name('admin.birthdays.index');
    Route::post('/birthdays', [\App\Http\Controllers\Admin\BirthdaysPageController::class, 'store'])->name('admin.birthdays.store');
    Route::put('/birthdays/{birthday}', [\App\Http\Controllers\Admin\BirthdaysPageController::class, 'update'])->name('admin.birthdays.update');
    Route::delete('/birthdays/{birthday}', [\App\Http\Controllers\Admin\BirthdaysPageController::class, 'destroy'])->name('admin.birthdays.destroy');
    Route::get('/companies', [\App\Http\Controllers\Admin\CompaniesPageController::class, 'index'])->name('admin.companies.index');
    Route::post('/companies', [\App\Http\Controllers\Admin\CompaniesPageController::class, 'store'])->name('admin.companies.store');
    Route::put('/companies/{company}', [\App\Http\Controllers\Admin\CompaniesPageController::class, 'update'])->name('admin.companies.update');
    Route::delete('/companies/{company}', [\App\Http\Controllers\Admin\CompaniesPageController::class, 'destroy'])->name('admin.companies.destroy');
    Route::get('/phonebook', [\App\Http\Controllers\Admin\PhonebookPageController::class, 'index'])->name('admin.phonebook.index');
    Route::post('/phonebook', [\App\Http\Controllers\Admin\PhonebookPageController::class, 'store'])->name('admin.phonebook.store');
    Route::put('/phonebook/{item}', [\App\Http\Controllers\Admin\PhonebookPageController::class, 'update'])->name('admin.phonebook.update');
    Route::delete('/phonebook/{item}', [\App\Http\Controllers\Admin\PhonebookPageController::class, 'destroy'])->name('admin.phonebook.destroy');
    Route::get('/phonebook-groups', [\App\Http\Controllers\Admin\PhonebookGroupPageController::class, 'index'])->name('admin.phonebook-groups.index');
    Route::post('/phonebook-groups', [\App\Http\Controllers\Admin\PhonebookGroupPageController::class, 'store'])->name('admin.phonebook-groups.store');
    Route::put('/phonebook-groups/{group}', [\App\Http\Controllers\Admin\PhonebookGroupPageController::class, 'update'])->name('admin.phonebook-groups.update');
    Route::delete('/phonebook-groups/{group}', [\App\Http\Controllers\Admin\PhonebookGroupPageController::class, 'destroy'])->name('admin.phonebook-groups.destroy');
    Route::get('/documents', [\App\Http\Controllers\Admin\DocumentsPageController::class, 'index'])->name('admin.documents.index');
    Route::post('/documents', [\App\Http\Controllers\Admin\DocumentsPageController::class, 'store'])->name('admin.documents.store');
    Route::delete('/documents/{document}', [\App\Http\Controllers\Admin\DocumentsPageController::class, 'destroy'])->name('admin.documents.destroy');
    Route::get('/users', [\App\Http\Controllers\Admin\UsersPageController::class, 'index'])->name('admin.users.index');
    Route::put('/users/{user}', [\App\Http\Controllers\Admin\UsersPageController::class, 'update'])->name('admin.users.update');
    Route::get('/rktube/playlists', [\App\Http\Controllers\Admin\RkTubePlaylistsPageController::class, 'index'])->name('admin.rktube.playlists.index');
    Route::get('/rktube/playlists/create', [\App\Http\Controllers\Admin\RkTubePlaylistsPageController::class, 'create'])->name('admin.rktube.playlists.create');
    Route::post('/rktube/playlists', [\App\Http\Controllers\Admin\RkTubePlaylistsPageController::class, 'store'])->name('admin.rktube.playlists.store');
    Route::get('/rktube/playlists/{playlist}/edit', [\App\Http\Controllers\Admin\RkTubePlaylistsPageController::class, 'edit'])->name('admin.rktube.playlists.edit');
    Route::put('/rktube/playlists/{playlist}', [\App\Http\Controllers\Admin\RkTubePlaylistsPageController::class, 'update'])->name('admin.rktube.playlists.update');
    Route::delete('/rktube/playlists/{playlist}', [\App\Http\Controllers\Admin\RkTubePlaylistsPageController::class, 'destroy'])->name('admin.rktube.playlists.destroy');
    Route::post('/rktube/playlists/{playlist}/videos/upload', [\App\Http\Controllers\Admin\RkTubePlaylistsPageController::class, 'uploadVideos'])->name('admin.rktube.playlists.upload-videos');
    Route::put('/rktube/playlists/{playlist}/videos/{video}', [\App\Http\Controllers\Admin\RkTubePlaylistsPageController::class, 'updateVideo'])->name('admin.rktube.playlists.update-video');
    Route::delete('/rktube/playlists/{playlist}/videos/{video}', [\App\Http\Controllers\Admin\RkTubePlaylistsPageController::class, 'removeVideo'])->name('admin.rktube.playlists.remove-video');
    Route::put('/rktube/playlists/{playlist}/videos/reorder', [\App\Http\Controllers\Admin\RkTubePlaylistsPageController::class, 'reorderVideos'])->name('admin.rktube.playlists.reorder-videos');
    Route::get('/rktube/categories', [\App\Http\Controllers\Admin\RkTubeCategoriesPageController::class, 'index'])->name('admin.rktube.categories.index');
    Route::post('/rktube/categories', [\App\Http\Controllers\Admin\RkTubeCategoriesPageController::class, 'store'])->name('admin.rktube.categories.store');
    Route::put('/rktube/categories/{category}', [\App\Http\Controllers\Admin\RkTubeCategoriesPageController::class, 'update'])->name('admin.rktube.categories.update');
    Route::delete('/rktube/categories/{category}', [\App\Http\Controllers\Admin\RkTubeCategoriesPageController::class, 'destroy'])->name('admin.rktube.categories.destroy');
    Route::get('/gallery', [\App\Http\Controllers\Admin\PhotoAlbumPageController::class, 'index'])->name('admin.gallery.index');
    Route::get('/gallery/create', [\App\Http\Controllers\Admin\PhotoAlbumPageController::class, 'create'])->name('admin.gallery.create');
    Route::post('/gallery', [\App\Http\Controllers\Admin\PhotoAlbumPageController::class, 'store'])->name('admin.gallery.store');
    Route::get('/gallery/{album}/edit', [\App\Http\Controllers\Admin\PhotoAlbumPageController::class, 'edit'])->name('admin.gallery.edit');
    Route::put('/gallery/{album}', [\App\Http\Controllers\Admin\PhotoAlbumPageController::class, 'update'])->name('admin.gallery.update');
    Route::delete('/gallery/{album}', [\App\Http\Controllers\Admin\PhotoAlbumPageController::class, 'destroy'])->name('admin.gallery.destroy');
    Route::post('/gallery/{album}/photos/upload', [\App\Http\Controllers\Admin\PhotoAlbumPageController::class, 'uploadPhotos'])->name('admin.gallery.upload-photos');
    Route::delete('/gallery/{album}/photos/{photo}', [\App\Http\Controllers\Admin\PhotoAlbumPageController::class, 'removePhoto'])->name('admin.gallery.remove-photo');
    Route::put('/gallery/{album}/photos/reorder', [\App\Http\Controllers\Admin\PhotoAlbumPageController::class, 'reorderPhotos'])->name('admin.gallery.reorder-photos');
    Route::get('/useful-links', [\App\Http\Controllers\Admin\UsefulLinksPageController::class, 'index'])->name('admin.useful-links.index');
    Route::post('/useful-links', [\App\Http\Controllers\Admin\UsefulLinksPageController::class, 'store'])->name('admin.useful-links.store');
    Route::put('/useful-links/{link}', [\App\Http\Controllers\Admin\UsefulLinksPageController::class, 'update'])->name('admin.useful-links.update');
    Route::delete('/useful-links/{link}', [\App\Http\Controllers\Admin\UsefulLinksPageController::class, 'destroy'])->name('admin.useful-links.destroy');
});

// Log Viewer (только для администраторов)
Route::middleware(['auth:sanctum', 'check.role:laravel-administrator'])->prefix('admin')->group(function () {
    Route::get('/logs', function () {
        return redirect('/log-viewer');
    });
});

// UniSharp Laravel File Manager (для TinyMCE: composer require unisharp/laravel-filemanager)
if (class_exists('UniSharp\LaravelFilemanager\Lfm')) {
    Route::group([
        'prefix' => 'laravel-filemanager',
        'middleware' => ['web', 'auth', 'check.role:laravel-administrator'],
    ], function () {
        \UniSharp\LaravelFilemanager\Lfm::routes();
    });
}
