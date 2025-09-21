<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Services


// Interfaces

// Auth Services
use App\Services\AuthService;
use App\Services\SearchService;
use App\Services\DashboardService;

use App\Services\BackOffice\UserService;
use App\Services\BackOffice\MediaService;
use App\Services\BackOffice\SettingService;
use App\Services\BackOffice\ActivityLogService;

// Upload manager related services
use App\Services\BackOffice\UploadService;
use App\Services\BackOffice\UploadCategoryService;

// Auth Interfaces
use App\Contracts\Service\AuthServiceContract;
use App\Contracts\Service\SearchServiceContract;
use App\Contracts\Service\DashboardServiceContract;

// Upload manager related contract
use App\Contracts\Service\BackOffice\UploadServiceContract;
use App\Contracts\Service\BackOffice\UploadCategoryServiceContract;

use App\Contracts\Service\BackOffice\UserServiceContract;
use App\Contracts\Service\BackOffice\MediaServiceContract;
use App\Contracts\Service\BackOffice\SettingServiceContract;
use App\Contracts\Service\BackOffice\ActivityLogServiceContract;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Auth
        $this->app->bind(DashboardServiceContract::class, DashboardService::class);
        $this->app->bind(AuthServiceContract::class, AuthService::class);
        $this->app->bind(SearchServiceContract::class, SearchService::class);

        $this->app->bind(UserServiceContract::class, UserService::class);
        $this->app->bind(MediaServiceContract::class, MediaService::class);

        $this->app->bind(SettingServiceContract::class, SettingService::class);
        $this->app->bind(ActivityLogServiceContract::class, ActivityLogService::class);

        // Upload manager related
        $this->app->bind(UploadServiceContract::class, UploadService::class);
        $this->app->bind(UploadCategoryServiceContract::class, UploadCategoryService::class);
    }

    public function boot(): void
    {
        //
    }
}
