<?php

namespace App\Observers;

use App\Helpers\CacheHelper;
use App\Models\GoogleAdsence;
use App\Jobs\CleanupGoogleAdsenceRelationsJob;

class GoogleAdsenceObserver
{
    public function deleting(GoogleAdsence $googleAdsence): void {
        CleanupGoogleAdsenceRelationsJob::dispatchSync($googleAdsence->id);
    }

    public function created(GoogleAdsence $googleAdsence): void
    {
        CacheHelper::invalidateModelAfterCommit($googleAdsence, CacheHelper::MODEL_GOOGLE_ADSENCE);
    }

    public function updated(GoogleAdsence $googleAdsence): void
    {
        CacheHelper::invalidateModelAfterCommit($googleAdsence, CacheHelper::MODEL_GOOGLE_ADSENCE);
    }

    public function deleted(GoogleAdsence $googleAdsence): void
    {
        CacheHelper::invalidateModelAfterCommit($googleAdsence, CacheHelper::MODEL_GOOGLE_ADSENCE);
    }
}
