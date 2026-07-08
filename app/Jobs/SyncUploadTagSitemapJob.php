<?php
namespace App\Jobs;

use App\Helpers\CacheHelper;
use App\Services\Cache\UploadTagCacheService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SyncUploadTagSitemapJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public UploadTagCacheService $uploadTagCacheService;

    public function __construct()
    {
        $this->uploadTagCacheService = app(UploadTagCacheService::class);
    }

    public function progressCooldown(): int
    {
        return 10;
    }

    public function uniqueId()
    {
        $currentTime = time();
        $uqRandom    = Str::random(15);
        return "upload-tag-sitemap-sync-jobs-{$uqRandom}-{$currentTime}";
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
            $dbRecordCount     = $this->uploadTagCacheService->dbRecordsCount();
            $cachedRecordTotal = $this->uploadTagCacheService->recordsCount(CacheHelper::KEY_SITEMAP);

            $dbLastPageNo     = $this->uploadTagCacheService->dbLastPageNo(null);
            $cachedLastPageNo = $this->uploadTagCacheService->lastPageNo(CacheHelper::KEY_SITEMAP);

            if (! ($cachedRecordTotal == $dbRecordCount)) {
                $pageStart = $cachedLastPageNo;
                if (! ($pageStart == null) && ($pageStart > 1)) {
                    $pageStart = $pageStart - 1;
                }
                $pageEnd = $cachedLastPageNo;

                if ($cachedLastPageNo < $dbLastPageNo) {
                    $pageStart = $cachedLastPageNo;
                    $pageEnd   = $dbLastPageNo;
                }

                foreach (range($pageStart, $pageEnd) as $page) {
                    $this->uploadTagCacheService->cachedRecords(CacheHelper::KEY_SITEMAP, 5000, $page);
                }
            }

            $this->uploadTagCacheService->cachedRecordsCount(CacheHelper::KEY_SITEMAP);
            $this->uploadTagCacheService->cachedLastPageNo(CacheHelper::KEY_SITEMAP);
        } catch (Exception $ex) {
            Log::error('Tag sitemap sync job error: ' . $ex->getMessage());
            throw $ex;
        }
    }
}
