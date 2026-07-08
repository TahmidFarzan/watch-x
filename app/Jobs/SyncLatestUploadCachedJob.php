<?php
namespace App\Jobs;

use App\Helpers\CacheHelper;
use App\Services\Cache\UploadCacheService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SyncLatestUploadCachedJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public UploadCacheService $uploadCacheService;

    public function __construct()
    {
        $this->uploadCacheService = app(UploadCacheService::class);
    }

    public function uniqueId()
    {
        $currentTime = time();
        $uqRandom    = Str::random(15);
        return "latest-uploads-cached-sync-{$uqRandom}-{$currentTime}";
    }

    public function retryAfter()
    {
        return 60;
    }

    public function backoff()
    {
        return [61, 123, 185];
    }

    public function handle(): void
    {
        try {
            $this->uploadCacheService->cachedLatest(CacheHelper::KEY_FEED);
            $this->uploadCacheService->cachedLatest(CacheHelper::KEY_SITEMAP);
        } catch (Exception $ex) {
            Log::error('Latest uploads cached job error: ' . $ex->getMessage());

            throw $ex;
        }
    }
}
