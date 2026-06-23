<?php

namespace App\Observers;

use App\Models\GoogleAdsence;
use App\Jobs\CleanupGoogleAdsenceRelationsJob;

class GoogleAdsenceObserver
{
    public function deleting(GoogleAdsence $googleAdsence): void {
        CleanupGoogleAdsenceRelationsJob::dispatchSync($googleAdsence->id);
    }
}
