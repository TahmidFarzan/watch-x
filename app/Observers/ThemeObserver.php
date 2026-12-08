<?php

namespace App\Observers;

use App\Helpers\CacheHelper;
use App\Models\Theme;
use App\Jobs\CleanupThemeRelationsJob;

class ThemeObserver
{
    public function deleting(Theme $theme): void {
        CleanupThemeRelationsJob::dispatchSync($theme->id);
    }

    public function created(Theme $theme): void
    {
        CacheHelper::invalidateModelAfterCommit($theme, CacheHelper::MODEL_THEME);
    }

    public function updated(Theme $theme): void
    {
        CacheHelper::invalidateModelAfterCommit($theme, CacheHelper::MODEL_THEME);
    }

    public function deleted(Theme $theme): void
    {
        CacheHelper::invalidateModelAfterCommit($theme, CacheHelper::MODEL_THEME);
    }
}
