<?php

namespace App\Providers;

use App\Contracts\BirthdayServiceInterface;
use App\Contracts\CacheServiceInterface;
use App\Contracts\ContactRepositoryInterface;
use App\Contracts\ContactServiceInterface;
use App\Contracts\BirthdayRepositoryInterface;
use App\Contracts\DepartmentRepositoryInterface;
use App\Contracts\DepartmentServiceInterface;
use App\Contracts\DirectorMessageRepositoryInterface;
use App\Contracts\DirectorMessageServiceInterface;
use App\Contracts\DocumentRepositoryInterface;
use App\Contracts\DocumentServiceInterface;
use App\Contracts\LdapServiceInterface;
use App\Contracts\MediaUploadServiceInterface;
use App\Contracts\MediaUploadRepositoryInterface;
use App\Contracts\NewsCategoryRepositoryInterface;
use App\Contracts\NewsCategoryServiceInterface;
use App\Contracts\NewsRepositoryInterface;
use App\Contracts\NewsServiceInterface;
use App\Contracts\CompanyRepositoryInterface;
use App\Contracts\CompanyServiceInterface;
use App\Contracts\PhonebookGroupRepositoryInterface;
use App\Contracts\PhonebookGroupServiceInterface;
use App\Contracts\PhonebookRepositoryInterface;
use App\Contracts\PhonebookServiceInterface;
use App\Contracts\PortalSettingRepositoryInterface;
use App\Contracts\PortalSettingServiceInterface;
use App\Contracts\RoleRepositoryInterface;
use App\Contracts\UserRepositoryInterface;
use App\Contracts\UsefulLinkRepositoryInterface;
use App\Contracts\UsefulLinkServiceInterface;
use App\Contracts\RkTubeCategoryRepositoryInterface;
use App\Contracts\RkTubeCategoryServiceInterface;
use App\Contracts\PhotoAlbumRepositoryInterface;
use App\Contracts\PhotoAlbumServiceInterface;
use App\Contracts\RkTubePlaylistRepositoryInterface;
use App\Contracts\RkTubePlaylistServiceInterface;
use App\Contracts\RkTubeVideoRepositoryInterface;
use App\Contracts\RkTubeVideoServiceInterface;
use App\Repositories\BirthdayRepository;
use App\Repositories\ContactRepository;
use App\Repositories\DepartmentRepository;
use App\Repositories\DirectorMessageRepository;
use App\Repositories\DocumentRepository;
use App\Repositories\MediaUploadRepository;
use App\Repositories\NewsCategoryRepository;
use App\Repositories\NewsRepository;
use App\Repositories\CompanyRepository;
use App\Repositories\PhonebookGroupRepository;
use App\Repositories\PhonebookRepository;
use App\Repositories\PortalSettingRepository;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use App\Repositories\UsefulLinkRepository;
use App\Repositories\PhotoAlbumRepository;
use App\Repositories\RkTubeCategoryRepository;
use App\Repositories\RkTubePlaylistRepository;
use App\Repositories\RkTubeVideoRepository;
use App\Services\BirthdayService;
use App\Services\CacheService;
use App\Services\ContactService;
use App\Services\DepartmentService;
use App\Services\DirectorMessageService;
use App\Services\DocumentService;
use App\Services\LdapService;
use App\Services\MediaUploadService;
use App\Services\NewsCategoryService;
use App\Services\NewsService;
use App\Services\CompanyService;
use App\Services\PhonebookGroupService;
use App\Services\PhonebookService;
use App\Services\PortalSettingService;
use App\Services\UsefulLinkService;
use App\Services\PhotoAlbumService;
use App\Services\RkTubeCategoryService;
use App\Services\RkTubePlaylistService;
use App\Services\RkTubeVideoService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     * 
     * Регистрируем привязки интерфейсов к реализациям для dependency injection
     */
    public function register(): void
    {
        // Привязка интерфейсов репозиториев к их реализациям
        $this->app->bind(NewsRepositoryInterface::class, NewsRepository::class);
        $this->app->bind(DirectorMessageRepositoryInterface::class, DirectorMessageRepository::class);
        $this->app->bind(BirthdayRepositoryInterface::class, BirthdayRepository::class);
        $this->app->bind(ContactRepositoryInterface::class, ContactRepository::class);
        $this->app->bind(DepartmentRepositoryInterface::class, DepartmentRepository::class);
        $this->app->bind(DocumentRepositoryInterface::class, DocumentRepository::class);
        $this->app->bind(MediaUploadRepositoryInterface::class, MediaUploadRepository::class);
        $this->app->bind(NewsCategoryRepositoryInterface::class, NewsCategoryRepository::class);
        $this->app->bind(CompanyRepositoryInterface::class, CompanyRepository::class);
        $this->app->bind(PhonebookRepositoryInterface::class, PhonebookRepository::class);
        $this->app->bind(PhonebookGroupRepositoryInterface::class, PhonebookGroupRepository::class);
        $this->app->bind(PortalSettingRepositoryInterface::class, PortalSettingRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(UsefulLinkRepositoryInterface::class, UsefulLinkRepository::class);
        $this->app->bind(PhotoAlbumRepositoryInterface::class, PhotoAlbumRepository::class);
        $this->app->bind(RkTubeCategoryRepositoryInterface::class, RkTubeCategoryRepository::class);
        $this->app->bind(RkTubePlaylistRepositoryInterface::class, RkTubePlaylistRepository::class);
        $this->app->bind(RkTubeVideoRepositoryInterface::class, RkTubeVideoRepository::class);

        // Привязка сервисов через интерфейсы
        $this->app->bind(NewsServiceInterface::class, NewsService::class);
        $this->app->bind(NewsCategoryServiceInterface::class, NewsCategoryService::class);
        $this->app->bind(DepartmentServiceInterface::class, DepartmentService::class);
        $this->app->bind(BirthdayServiceInterface::class, BirthdayService::class);
        $this->app->bind(ContactServiceInterface::class, ContactService::class);
        $this->app->bind(CompanyServiceInterface::class, CompanyService::class);
        $this->app->bind(PhonebookServiceInterface::class, PhonebookService::class);
        $this->app->bind(PhonebookGroupServiceInterface::class, PhonebookGroupService::class);
        $this->app->bind(DocumentServiceInterface::class, DocumentService::class);
        $this->app->bind(UsefulLinkServiceInterface::class, UsefulLinkService::class);
        $this->app->bind(DirectorMessageServiceInterface::class, DirectorMessageService::class);
        $this->app->bind(PortalSettingServiceInterface::class, PortalSettingService::class);
        $this->app->bind(MediaUploadServiceInterface::class, MediaUploadService::class);
        $this->app->bind(PhotoAlbumServiceInterface::class, PhotoAlbumService::class);
        $this->app->bind(RkTubeCategoryServiceInterface::class, RkTubeCategoryService::class);
        $this->app->bind(RkTubePlaylistServiceInterface::class, RkTubePlaylistService::class);
        $this->app->bind(RkTubeVideoServiceInterface::class, RkTubeVideoService::class);
        $this->app->singleton(LdapServiceInterface::class, LdapService::class);
        $this->app->singleton(CacheServiceInterface::class, CacheService::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
