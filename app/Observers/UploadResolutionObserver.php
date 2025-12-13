<?php
namespace App\Observers;

use App\Jobs\CleanupUploadResolutionRelationsJob;
use App\Jobs\SyncUploadResolutionSitemapJob;
use App\Models\UploadResolution;

class UploadResolutionObserver
{
    public function deleting(UploadResolution $uploadResolution): void
    {
        CleanupUploadResolutionRelationsJob::dispatch($uploadResolution->id);
    }
}
