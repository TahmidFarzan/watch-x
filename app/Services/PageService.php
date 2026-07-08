<?php
namespace App\Services;

use App\Helpers\CacheHelper;
use App\Helpers\PageHelper;
use App\Models\Page;
use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use App\Services\Cache\PageCacheService;
use App\Services\Cache\UploadCacheService;
use App\Services\Cache\UploadCategoryCacheService;
use App\Services\Cache\UploadTagCacheService;
use Illuminate\Http\Request;

class PageService
{
    protected int $cachedTTL = 300;

    public UploadCacheService $uploadCacheService;
    public UploadCategoryCacheService $uploadCategoryCacheService;
    public UploadTagCacheService $uploadTagCacheService;
    public PageCacheService $pageCacheService;

    public function __construct(UploadCacheService $uploadCacheService, UploadCategoryCacheService $uploadCategoryCacheService, UploadTagCacheService $uploadTagCacheService, PageCacheService $pageCacheService)
    {
        $this->uploadCacheService         = $uploadCacheService;
        $this->uploadCategoryCacheService = $uploadCategoryCacheService;
        $this->uploadTagCacheService      = $uploadTagCacheService;
        $this->pageCacheService           = $pageCacheService;
    }

    public function page(string $slugTree): Page
    {

        return $this->pageCacheService->recordBySlugTree(CacheHelper::KEY_PAGE, $slugTree, $this->cachedTTL);
    }

    public function homePage(): Page
    {
        return $this->pageCacheService->recordByUseAs(CacheHelper::KEY_PAGE, PageHelper::DAFAULT_USE_AS_HOME, $this->cachedTTL);
    }

    public function latestPage(): Page
    {
        return $this->pageCacheService->recordByUseAs(CacheHelper::KEY_PAGE, PageHelper::DAFAULT_USE_AS_LATEST, $this->cachedTTL);
    }

    public function searchPage(): Page
    {
        return $this->pageCacheService->recordByUseAs(CacheHelper::KEY_PAGE, PageHelper::DAFAULT_USE_AS_SEARCH, $this->cachedTTL);
    }

    public function uploadCategory(string $slugTree): UploadCategory
    {
        return $this->uploadCategoryCacheService->recordBySlugTree(CacheHelper::KEY_PAGE, $slugTree, $this->cachedTTL);
    }

    public function uploadTag(string $slug): UploadTag
    {
        return $this->uploadTagCacheService->recordBySlugOrId(CacheHelper::KEY_PAGE, $slug, $this->cachedTTL);
    }

    public function upload(string $slug): Upload
    {
        return $this->uploadCacheService->record(CacheHelper::KEY_PAGE, $slug, $this->cachedTTL);
    }

    public function uploads(Request $request, $useCursurPagination = false)
    {
        $perPage = (int) $request->input('per_page', 15);
        return $this->uploadCacheService->filteredRecords(CacheHelper::KEY_PAGE, $request, $perPage, $this->cachedTTL, $useCursurPagination);
    }

    public function uploadCategoryUploads(Request $request, UploadCategory $uploadCategory)
    {
        return $this->uploadCacheService->filteredRecordsForUploadCategory(CacheHelper::KEY_PAGE, $request, 15, $this->cachedTTL, $uploadCategory->id, false);
    }

    public function uploadTagUploads(Request $request, UploadTag $uploadTag)
    {
        return $this->uploadCacheService->filteredRecordsForUploadTag(CacheHelper::KEY_PAGE, $request, 15, $this->cachedTTL, $uploadTag->id, false);
    }

    public function homePopularUploads()
    {
        $limit     = 15;
        $poolLimit = 35;

        $request = new Request([
            'is_populer' => true,
        ]);

        $cachedKey = CacheHelper::KEY_PAGE .":". CacheHelper::KEY_PAGE_HOME .":". CacheHelper::KEY_PAGE_SECTION_POPULER;

        $result = $this->uploadCacheService->filterRecordsLimit(
            $cachedKey,
            $request,
            $limit,
            $this->cachedTTL
        );

        if ($result->isEmpty()) {
            $result = $this->homeFallbackUploads($limit, $poolLimit);
        }

        return $result;
    }

    public function homeLatestAddedUploads()
    {
        $limit     = 14;
        $poolLimit = 35;

        $request = new Request([
            'is_latest_added' => true,
        ]);

        $cachedKey = CacheHelper::KEY_PAGE .":". CacheHelper::KEY_PAGE_HOME .":". CacheHelper::KEY_PAGE_SECTION_LATEST_ADDED;

        $result = $this->uploadCacheService->filterRecordsLimit(
            $cachedKey,
            $request,
            $limit,
            $this->cachedTTL
        );

        if ($result->isEmpty()) {
            $result = $this->homeFallbackUploads($limit, $poolLimit);
        }

        return $result;
    }

    public function homeTrendingUploads()
    {
        $limit     = 16;
        $poolLimit = 35;

        $request = new Request([
            'is_trending' => true,
        ]);

        $cachedKey = CacheHelper::KEY_PAGE .":". CacheHelper::KEY_PAGE_HOME .":". CacheHelper::KEY_PAGE_SECTION_TRENDING;

        $result = $this->uploadCacheService->filterRecordsLimit(
            $cachedKey,
            $request,
            $limit,
            $this->cachedTTL
        );

        if ($result->isEmpty()) {
            $result = $this->homeFallbackUploads($limit, $poolLimit);
        }

        return $result;
    }

    public function homeLatestReleaseUploads()
    {
        $limit     = 16;
        $poolLimit = 35;

        $request = new Request([
            'is_latest_release' => true,
        ]);

        $cachedKey = CacheHelper::KEY_PAGE .":". CacheHelper::KEY_PAGE_HOME .":". CacheHelper::KEY_PAGE_SECTION_LATEST_RELEASE;

        $result = $this->uploadCacheService->filterRecordsLimit(
            $cachedKey,
            $request,
            $limit,
            $this->cachedTTL
        );

        if ($result->isEmpty()) {
            $result = $this->homeFallbackUploads($limit, $poolLimit);
        }

        return $result;
    }

    public function homeAllUploads(Request $request)
    {
        $useCursurPagination = $request->boolean('cursor_pagination') || $request->filled('cursor');

        $perPage   = (int) $request->input('per_page', 16);
        $cachedKey = CacheHelper::KEY_PAGE . CacheHelper::KEY_PAGE_HOME . CacheHelper::KEY_PAGE_SECTION_ALL;

        return $this->uploadCacheService->filteredRecords($cachedKey, $request, $perPage, $this->cachedTTL, $useCursurPagination);
    }

    public function uploadHitCounterCalculate(Upload $upload): void
    {
        $sessionKey = "upload_hit_counted_{$upload->id}";

        if (! session()->has($sessionKey)) {
            $upload->increment('hit_count');

            session()->put($sessionKey, true);
        }
    }

    private function homeFallbackUploads($limit = 15, $poolLimit = 35)
    {
        $cachedKey = CacheHelper::KEY_PAGE .":". CacheHelper::KEY_PAGE_HOME .":". CacheHelper::KEY_PAGE_SECTION_FALLBACK;
        return $this->uploadCacheService->fallbackRecords($cachedKey, $poolLimit, $limit, $this->cachedTTL);
    }
}
