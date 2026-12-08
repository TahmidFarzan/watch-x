<?php

namespace App\Observers;

use App\Helpers\CacheHelper;
use App\Models\UploadDownloadLink;

class UploadDownloadLinkObserver
{
    public function created(UploadDownloadLink $uploadDownloadLink): void
    {
        CacheHelper::invalidateModelAfterCommit($uploadDownloadLink, CacheHelper::MODEL_UPLOAD_DOWNLOAD_LINK);
    }

    public function updated(UploadDownloadLink $uploadDownloadLink): void
    {
        CacheHelper::invalidateModelAfterCommit($uploadDownloadLink, CacheHelper::MODEL_UPLOAD_DOWNLOAD_LINK);
    }

    public function deleted(UploadDownloadLink $uploadDownloadLink): void
    {
        CacheHelper::invalidateModelAfterCommit($uploadDownloadLink, CacheHelper::MODEL_UPLOAD_DOWNLOAD_LINK);
    }
}
