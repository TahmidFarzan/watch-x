<?php
namespace App\Observers;

use App\Helpers\CacheHelper;
use App\Jobs\CleanupUploadDownloadResolutionRelationsJob;
use App\Models\UploadDownloadResolution;

class UploadDownloadResolutionObserver
{
    public function deleting(UploadDownloadResolution $uploadDownloadResolution): void
    {
        CleanupUploadDownloadResolutionRelationsJob::dispatch($uploadDownloadResolution->id);
    }

    public function created(UploadDownloadResolution $uploadDownloadResolution): void
    {
        CacheHelper::invalidateModelAfterCommit($uploadDownloadResolution, CacheHelper::MODEL_UPLOAD_DOWNLOAD_RESOLUTION);
    }

    public function updated(UploadDownloadResolution $uploadDownloadResolution): void
    {
        CacheHelper::invalidateModelAfterCommit($uploadDownloadResolution, CacheHelper::MODEL_UPLOAD_DOWNLOAD_RESOLUTION);
    }

    public function deleted(UploadDownloadResolution $uploadDownloadResolution): void
    {
        CacheHelper::invalidateModelAfterCommit($uploadDownloadResolution, CacheHelper::MODEL_UPLOAD_DOWNLOAD_RESOLUTION);
    }
}
