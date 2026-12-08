<?php

namespace App\Services;

use App\Helpers\CacheHelper;
use App\Services\Cache\PageCacheService;
use App\Services\Cache\UploadCacheService;
use App\Services\Cache\UploadCategoryCacheService;
use App\Services\Cache\UploadTagCacheService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class SitemapService
{
    private UploadCacheService $uploadCacheService;
    private UploadTagCacheService $uploadTagCacheService;
    private UploadCategoryCacheService $uploadCategoryCacheService;
    private PageCacheService $pageCacheService;

    public function __construct(
        UploadCategoryCacheService $uploadCategoryCacheService,
        UploadTagCacheService $uploadTagCacheService,
        UploadCacheService $uploadCacheService,
        PageCacheService $pageCacheService
    ) {
        $this->uploadCategoryCacheService = $uploadCategoryCacheService;
        $this->uploadTagCacheService      = $uploadTagCacheService;
        $this->uploadCacheService         = $uploadCacheService;
        $this->pageCacheService           = $pageCacheService;
    }

    public function getUploadCategories(Request $request): LengthAwarePaginator
    {
        return $this->uploadCategoryCacheService->getRecords(CacheHelper::SCOPE_SITEMAP, $request);
    }

    public function getUploadCategoriesLastPageNo(): int
    {
        return $this->uploadCategoryCacheService->getLastPageNo(CacheHelper::SCOPE_SITEMAP);
    }

    public function getUploadTags(Request $request): LengthAwarePaginator
    {
        return $this->uploadTagCacheService->getRecords(CacheHelper::SCOPE_SITEMAP, $request);
    }

    public function getUploadTagsLastPageNo(): int
    {
        return $this->uploadTagCacheService->getLastPageNo(CacheHelper::SCOPE_SITEMAP);
    }

    public function getUploads(Request $request): LengthAwarePaginator
    {
        return $this->uploadCacheService->getRecords(CacheHelper::SCOPE_SITEMAP, $request);
    }

    public function getUploadsLastPageNo(): int
    {
        return $this->uploadCacheService->getLastPageNo(CacheHelper::SCOPE_SITEMAP);
    }

    public function latestUploads(): Collection
    {
        return $this->uploadCacheService->getLatest(CacheHelper::SCOPE_SITEMAP);
    }

    public function getPages(Request $request): LengthAwarePaginator
    {
        return $this->pageCacheService->getRecords(CacheHelper::SCOPE_SITEMAP, $request);
    }

    public function getPagesLastPageNo(): int
    {
        return $this->pageCacheService->getLastPageNo(CacheHelper::SCOPE_SITEMAP);
    }
}
