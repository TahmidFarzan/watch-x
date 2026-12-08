<?php

namespace App\Observers;

use App\Helpers\CacheHelper;
use App\Models\Menu;
use App\Jobs\CleanupMenuRelationsJob;

class MenuObserver
{
    public function deleting(Menu $menu): void {
        CleanupMenuRelationsJob::dispatchSync($menu->id);
    }

    public function created(Menu $menu): void
    {
        CacheHelper::invalidateModelAfterCommit($menu, CacheHelper::MODEL_MENU);
    }

    public function updated(Menu $menu): void
    {
        CacheHelper::invalidateModelAfterCommit($menu, CacheHelper::MODEL_MENU);
    }

    public function deleted(Menu $menu): void
    {
        CacheHelper::invalidateModelAfterCommit($menu, CacheHelper::MODEL_MENU);
    }
}
