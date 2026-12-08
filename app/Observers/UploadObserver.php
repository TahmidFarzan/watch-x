<?php

namespace App\Observers;

use App\Helpers\CacheHelper;
use App\Models\Upload;
use App\Jobs\CleanupUploadRelationsJob;

class UploadObserver
{
    public function deleting(Upload $upload): void
    {
        CleanupUploadRelationsJob::dispatchSync($upload->id);
    }

    public function created(Upload $upload): void
    {
        CacheHelper::invalidateModelAfterCommit($upload, CacheHelper::MODEL_UPLOAD);
    }

    public function updated(Upload $upload): void
    {
        if (! array_diff_key($upload->getChanges(), array_flip(['hit_count', $upload->getUpdatedAtColumn()]))) {
            return;
        }

        CacheHelper::invalidateModelAfterCommit($upload, CacheHelper::MODEL_UPLOAD);
    }

    public function deleted(Upload $upload): void
    {
        CacheHelper::invalidateModelAfterCommit($upload, CacheHelper::MODEL_UPLOAD);
    }
}
