<?php

namespace App\Observers;

use app\Helpers\ArtisanCommandHelper;
use App\Services\Cache\SettingCacheService;
use App\Jobs\CleanupSettingRelationsJob;
use App\Models\Setting;

class SettingObserver
{
    public function saved(Setting $setting): void
    {
        $this->cacheRefresh();
    }

    public function deleting(Setting $setting): void
    {
        CleanupSettingRelationsJob::dispatchSync($setting->id);
    }

    public function deleted(Setting $setting): void
    {
        $this->cacheRefresh();
    }

    private function cacheRefresh(): void
    {
        ArtisanCommandHelper::configClear();
        ArtisanCommandHelper::configCache();

        SettingCacheService::clearCached();
    }
}
