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
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Pagination\LengthAwarePaginator;

class PageService
{
    private int $cachedTTL = 300;

    private UploadCacheService $uploadCacheService;
    private UploadCategoryCacheService $uploadCategoryCacheService;
    private UploadTagCacheService $uploadTagCacheService;
    private PageCacheService $pageCacheService;

    public function __construct(UploadCacheService $uploadCacheService, UploadCategoryCacheService $uploadCategoryCacheService, UploadTagCacheService $uploadTagCacheService, PageCacheService $pageCacheService)
    {
        $this->uploadCacheService         = $uploadCacheService;
        $this->uploadCategoryCacheService = $uploadCategoryCacheService;
        $this->uploadTagCacheService      = $uploadTagCacheService;
        $this->pageCacheService           = $pageCacheService;
    }

    public function page(string $slugTree): Page
    {
        return $this->pageCacheService->getRecordBySlugTree(CacheHelper::SCOPE_PAGE, $slugTree, $this->cachedTTL);
    }

    public function homePage(): Page
    {
        return $this->pageCacheService->getRecordByUseAs(CacheHelper::SCOPE_PAGE, PageHelper::DAFAULT_USE_AS_HOME, $this->cachedTTL);
    }

    public function latestPage(): Page
    {
        return $this->pageCacheService->getRecordByUseAs(CacheHelper::SCOPE_PAGE, PageHelper::DAFAULT_USE_AS_LATEST, $this->cachedTTL);
    }

    public function searchPage(): Page
    {
        return $this->pageCacheService->getRecordByUseAs(CacheHelper::SCOPE_PAGE, PageHelper::DAFAULT_USE_AS_SEARCH, $this->cachedTTL);
    }

    public function uploadCategory(string $slugTree): UploadCategory
    {
        return $this->uploadCategoryCacheService->getRecordBySlugTree(CacheHelper::SCOPE_PAGE, $slugTree, $this->cachedTTL);
    }

    public function uploadTag(string $slug): UploadTag
    {
        return $this->uploadTagCacheService->getRecordBySlug(CacheHelper::SCOPE_PAGE, $slug, $this->cachedTTL);
    }

    public function upload(string $slug): Upload
    {
        return $this->uploadCacheService->getRecord(CacheHelper::SCOPE_PAGE, $slug, $this->cachedTTL);
    }

    public function uploads(Request $request, bool $useCursurPagination = false): LengthAwarePaginator|CursorPaginator
    {
        return $this->uploadCacheService->getRecords(CacheHelper::SCOPE_PAGE, $request, null, 15, $useCursurPagination, $this->cachedTTL);
    }

    public function uploadCategoryUploads(Request $request, UploadCategory $uploadCategory): LengthAwarePaginator
    {
        return $this->uploadCacheService->getRecords(CacheHelper::SCOPE_PAGE, $request, $uploadCategory, 15, false, $this->cachedTTL);
    }

    public function uploadTagUploads(Request $request, UploadTag $uploadTag): LengthAwarePaginator
    {
        return $this->uploadCacheService->getRecords(CacheHelper::SCOPE_PAGE, $request, $uploadTag, 15, false, $this->cachedTTL);
    }

    public function homePopularUploads(): Collection
    {
        $limit     = 15;
        $poolLimit = 35;

        $request = new Request([
            'is_populer' => true,
        ]);

        $result = $this->uploadCacheService->getRecordsLimit(
            CacheHelper::SCOPE_HOME,
            $request,
            null,
            $limit,
            $this->cachedTTL
        );

        if ($result->isEmpty()) {
            $result = $this->homeFallbackUploads($limit, $poolLimit);
        }

        return $result;
    }

    public function homeLatestAddedUploads(): Collection
    {
        $limit     = 14;
        $poolLimit = 35;

        $request = new Request([
            'is_latest_added' => true,
        ]);

        $result = $this->uploadCacheService->getRecordsLimit(
            CacheHelper::SCOPE_HOME,
            $request,
            null,
            $limit,
            $this->cachedTTL
        );

        if ($result->isEmpty()) {
            $result = $this->homeFallbackUploads($limit, $poolLimit);
        }

        return $result;
    }

    public function homeTrendingUploads(): Collection
    {
        $limit     = 16;
        $poolLimit = 35;

        $request = new Request([
            'is_trending' => true,
        ]);

        $result = $this->uploadCacheService->getRecordsLimit(
            CacheHelper::SCOPE_HOME,
            $request,
            null,
            $limit,
            $this->cachedTTL
        );

        if ($result->isEmpty()) {
            $result = $this->homeFallbackUploads($limit, $poolLimit);
        }

        return $result;
    }

    public function homeLatestReleaseUploads(): Collection
    {
        $limit     = 16;
        $poolLimit = 35;

        $request = new Request([
            'is_latest_release' => true,
        ]);

        $result = $this->uploadCacheService->getRecordsLimit(
            CacheHelper::SCOPE_HOME,
            $request,
            null,
            $limit,
            $this->cachedTTL
        );

        if ($result->isEmpty()) {
            $result = $this->homeFallbackUploads($limit, $poolLimit);
        }

        return $result;
    }

    public function homeAllUploads(Request $request): LengthAwarePaginator|CursorPaginator
    {
        $useCursurPagination = $request->boolean('cursor_pagination') || $request->filled('cursor');
        $perPage = (int) $request->input('per_page', 16);

        return $this->uploadCacheService->getRecords(CacheHelper::SCOPE_HOME, $request, null, $perPage, $useCursurPagination, $this->cachedTTL);
    }

    public function uploadHitCounterCalculate(Upload $upload): void
    {
        $sessionKey = "upload_hit_counted_{$upload->id}";

        if (! session()->has($sessionKey)) {
            $upload->increment('hit_count');

            session()->put($sessionKey, true);
        }
    }

    private function homeFallbackUploads(int $limit = 15, int $poolLimit = 35): Collection
    {
        return $this->uploadCacheService->getFallbackRecords(CacheHelper::SCOPE_HOME, $poolLimit, $limit, $this->cachedTTL);
    }
}
