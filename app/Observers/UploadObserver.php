<?php

namespace App\Observers;

use App\Models\Upload;
use Illuminate\Support\Str;
use App\Jobs\SyncLatestUploadCachedJob;
use App\Jobs\SyncUploadSitemapJob;
use App\Jobs\CleanupUploadRelationsJob;

class UploadObserver
{
    public function deleting(Upload $upload): void
    {
        CleanupUploadRelationsJob::dispatchSync($upload->id);
    }

    public function created(Upload $upload): void {
		SyncUploadSitemapJob::dispatch();
		SyncLatestUploadCachedJob::dispatch();
	}

	public function updated(Upload $upload): void {
		SyncUploadSitemapJob::dispatch();
		SyncLatestUploadCachedJob::dispatch();
	}

	public function deleted(Upload $upload): void {
		SyncUploadSitemapJob::dispatch();
		SyncLatestUploadCachedJob::dispatch();
	}
}
