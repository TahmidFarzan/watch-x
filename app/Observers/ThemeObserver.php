<?php

namespace App\Observers;

use App\Models\Theme;
use App\Jobs\CleanupThemeRelationsJob;

class ThemeObserver
{
    public function deleting(Theme $theme): void {
        CleanupThemeRelationsJob::dispatchSync($theme->id);
    }
}
