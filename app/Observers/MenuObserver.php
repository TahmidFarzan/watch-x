<?php

namespace App\Observers;

use App\Models\Menu;
use App\Jobs\CleanupMenuRelationsJob;

class MenuObserver
{
    public function deleting(Menu $menu): void {
        CleanupMenuRelationsJob::dispatchSync($menu->id);
    }
}
