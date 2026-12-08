<?php
namespace App\Observers;

use App\Helpers\CacheHelper;
use App\Jobs\CleanupUploadTagRelationsJob;
use App\Models\UploadTag;

class UploadTagObserver
{
    public function deleting(UploadTag $uploadTag): void
    {
        CleanupUploadTagRelationsJob::dispatch($uploadTag->id);
    }

    public function created(UploadTag $uploadTag): void
    {
        CacheHelper::invalidateModelAfterCommit($uploadTag, CacheHelper::MODEL_UPLOAD_TAG);
    }

    public function updated(UploadTag $uploadTag): void
    {
        CacheHelper::invalidateModelAfterCommit($uploadTag, CacheHelper::MODEL_UPLOAD_TAG);
    }

    public function deleted(UploadTag $uploadTag): void
    {
        CacheHelper::invalidateModelAfterCommit($uploadTag, CacheHelper::MODEL_UPLOAD_TAG);
    }
}
