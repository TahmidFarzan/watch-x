<?php
namespace App\Jobs;

use App\Helpers\CacheHelper;
use App\Services\Cache\UploadCategoryCacheService;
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

class SyncUploadCategorySitemapJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public UploadCategoryCacheService $uploadCategoryCacheService;

    public function __construct()
    {
        $this->uploadCategoryCacheService = app(UploadCategoryCacheService::class);
    }

    public function progressCooldown(): int
    {
        return 10;
    }

    public function uniqueId()
    {
        $currentTime = time();
        $uqRandom    = Str::random(15);
        return "upload-category-sitemap-sync-jobs-{$uqRandom}-{$currentTime}";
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
            $dbRecordCount     = $this->uploadCategoryCacheService->dbRecordsCount();
            $cachedRecordTotal = $this->uploadCategoryCacheService->recordsCount(CacheHelper::KEY_SITEMAP);

            $dbLastPageNo     = $this->uploadCategoryCacheService->dbLastPageNo(null);
            $cachedLastPageNo = $this->uploadCategoryCacheService->lastPageNo(CacheHelper::KEY_SITEMAP);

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
                    $this->uploadCategoryCacheService->cachedRecords(CacheHelper::KEY_SITEMAP, null, $page);
                }
            }

            $this->uploadCategoryCacheService->cachedRecordsCount(CacheHelper::KEY_SITEMAP);
            $this->uploadCategoryCacheService->cachedLastPageNo(CacheHelper::KEY_SITEMAP);
        } catch (Exception $ex) {
            Log::error('Category sitemap sync job error: ' . $ex->getMessage());

            throw $ex;
        }
    }
}
