<?php

namespace App\Observers;

use App\Models\Theme;
use App\Jobs\CleanupProductTagRelationsJob;

class ThemeObserver
{
    public function deleting(Theme $theme): void {
        CleanupProductTagRelationsJob::dispatchSync($theme->id);
    }
}
