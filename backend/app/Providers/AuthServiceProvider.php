<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Определяем Gate для проверки ролей
        Gate::define('is-admin', function ($user) {
            return $user->isAdministrator();
        });
        
        Gate::define('is-user', function ($user) {
            return $user->hasRole('laravel-user') || $user->isAdministrator();
        });
    }
}
