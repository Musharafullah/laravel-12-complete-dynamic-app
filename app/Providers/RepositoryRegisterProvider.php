<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryRegisterProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Interface\UserInterface::class, \App\Repositories\UserRepository::class);
        $this->app->bind(\App\Interfaces\UserInterface::class, \App\Repositories\UserRepository::class);
        $this->app->bind(\App\Interfaces\AuthSidebarMenuInterface::class, \App\Repositories\AuthSidebarMenuRepository::class);
        $this->app->bind(\App\Interfaces\CategoryInterface::class, \App\Repositories\CategoryRepository::class);
        $this->app->bind(\App\Interfaces\PostInterface::class, \App\Repositories\PostRepository::class);
        $this->app->bind(\App\Interfaces\RoleInterface::class, \App\Repositories\RoleRepository::class);
        $this->app->bind(\App\Interfaces\PermissionInterface::class, \App\Repositories\PermissionRepository::class);
        $this->app->bind(\App\Interfaces\SettingInterface::class, \App\Repositories\SettingRepository::class);
        $this->app->bind(\App\Interfaces\PasswordInterface::class, \App\Repositories\PasswordRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
