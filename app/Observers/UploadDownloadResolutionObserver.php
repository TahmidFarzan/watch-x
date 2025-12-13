<?php
namespace App\Observers;

use App\Jobs\CleanupUploadDownloadResolutionRelationsJob;
use App\Jobs\SyncUploadDownloadResolutionSitemapJob;
use App\Models\UploadDownloadResolution;

class UploadDownloadResolutionObserver
{
    public function deleting(UploadDownloadResolution $uploadDownloadResolution): void
    {
        CleanupUploadDownloadResolutionRelationsJob::dispatch($uploadDownloadResolution->id);
    }
}
