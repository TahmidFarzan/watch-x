<?php
namespace App\Observers;

use App\Helpers\CacheHelper;
use App\Jobs\CleanupSettingRelationsJob;
use App\Models\Setting;

class SettingObserver
{
    public function deleting(Setting $setting): void
    {
        CleanupSettingRelationsJob::dispatchSync($setting->id);
    }

    public function saved(Setting $setting): void
    {
        CacheHelper::invalidateModelAfterCommit($setting, CacheHelper::MODEL_SETTING);
    }

    public function deleted(Setting $setting): void
    {
        CacheHelper::invalidateModelAfterCommit($setting, CacheHelper::MODEL_SETTING);
    }
}
