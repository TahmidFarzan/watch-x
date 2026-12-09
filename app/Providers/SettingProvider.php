<?php
namespace App\Providers;

use App\Services\SiteService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class SettingProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('app', function ($view) {
            $settingGoogleAds = app(SiteService::class)->googleAdsSetting();

            $view->with(compact('settingGoogleAds'));
        });
    }
}
