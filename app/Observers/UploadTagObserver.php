<?php
namespace App\Observers;

use App\Jobs\CleanupUploadTagRelationsJob;
use App\Models\UploadTag;

class UploadTagObserver
{
    public function deleting(UploadTag $uploadTag): void
    {
        CleanupUploadTagRelationsJob::dispatch($uploadTag->id);
    }


}
