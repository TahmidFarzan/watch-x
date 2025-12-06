<?php
namespace App\Jobs;

use App\Services\Cache\UploadCacheService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use romanzipp\QueueMonitor\Traits\IsMonitored;
use Illuminate\Support\Facades\Log;

class SyncUploadSitemapJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public UploadCacheService $uploadCacheService;

    public function __construct()
    {
        $this->uploadCacheService = app(UploadCacheService::class);
    }

    public function progressCooldown(): int
    {
        return 10;
    }

    public function uniqueId()
    {
        $currentTime = time();
        $uqRandom    = Str::random(15);
        return "upload-sitemap-sync-jobs-{$uqRandom}-{$currentTime}";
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
            $dbRecordCount     = $this->uploadCacheService->dbRecordsCount();
            $cachedRecordTotal = $this->uploadCacheService->recordsCount("sitemap");

            $dbLastPageNo           = $this->uploadCacheService->dbLastPageNo(null);
            $cachedRecordLastPageNo = $this->uploadCacheService->lastPageNo("sitemap");

            if (! ($cachedRecordTotal == $dbRecordCount)) {
                $pageStart = $cachedRecordLastPageNo;
                if (! ($pageStart == null) && ($pageStart > 1)) {
                    $pageStart = $pageStart - 1;
                }
                $pageEnd = $cachedRecordLastPageNo;

                if ($cachedRecordLastPageNo < $dbLastPageNo) {
                    $pageStart = $cachedRecordLastPageNo;
                    $pageEnd   = $dbLastPageNo;
                }

                foreach (range($pageStart, $pageEnd) as $page) {
                    $this->uploadCacheService->cachedRecords("sitemap", null, $page);
                }
            }

            $this->uploadCacheService->cachedLatest("sitemap");
            $this->uploadCacheService->cachedRecordsCount("sitemap");
            $this->uploadCacheService->cachedRecordLastPageNo("sitemap");
        } catch (Exception $ex) {
            Log::error('Upload sitemap sync job error: ' . $ex->getMessage());

            throw $ex;
        }
    }
}
