<?php

namespace App\Observers;

use App\Models\Upload;
use Illuminate\Support\Str;

use App\Jobs\CleanupUploadRelationsJob;

class UploadObserver
{
    public function deleting(Upload $upload): void
    {
        CleanupUploadRelationsJob::dispatchSync($upload->id);
    }
}
