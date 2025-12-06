<?php
namespace App\Observers;

use App\Jobs\CleanupUploadTagRelationsJob;
use App\Jobs\SyncUploadTagSitemapJob;
use App\Models\UploadTag;

class UploadTagObserver
{
    public function deleting(UploadTag $uploadTag): void
    {
        CleanupUploadTagRelationsJob::dispatch($uploadTag->id);
    }

    public function created(UploadTag $uploadTag): void
    {
        SyncUploadTagSitemapJob::dispatch();
    }

    public function deleted(UploadTag $uploadTag): void
    {
        SyncUploadTagSitemapJob::dispatch();
    }
}
