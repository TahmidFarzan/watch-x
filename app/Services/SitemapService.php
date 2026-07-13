<?php
namespace App\Services;

use App\Helpers\CacheHelper;
use App\Services\Cache\PageCacheService;
use App\Services\Cache\UploadCacheService;
use App\Services\Cache\UploadCategoryCacheService;
use App\Services\Cache\UploadTagCacheService;
use Illuminate\Http\Request;

class SitemapService
{
    protected UploadCacheService $uploadCacheService;
    protected UploadTagCacheService $uploadTagCacheService;
    protected UploadCategoryCacheService $uploadCategoryCacheService;
    protected PageCacheService $pageCacheService;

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

    public function getUploadCategories(Request $request)
    {
        return $this->uploadCategoryCacheService->getRecords(CacheHelper::KEY_SITEMAP, $request);
    }

    public function getUploadCategoriesLastPageNo()
    {
        return $this->uploadCategoryCacheService->getLastPageNo(CacheHelper::KEY_SITEMAP);
    }

    public function getUploadTags(Request $request)
    {
        return $this->uploadTagCacheService->getRecords(CacheHelper::KEY_SITEMAP, $request);
    }

    public function getUploadTagsLastPageNo()
    {
        return $this->uploadTagCacheService->getLastPageNo(CacheHelper::KEY_SITEMAP);
    }

    public function getUploads(Request $request)
    {
        $page = $request->query('page', 1);
        return $this->uploadCacheService->getRecords(CacheHelper::KEY_SITEMAP, null,null, $page);
    }

    public function getUploadsLastPageNo()
    {
        return $this->uploadCacheService->getLastPageNo(CacheHelper::KEY_SITEMAP);
    }

    public function latestUploads()
    {
        return $this->uploadCacheService->getLatest(CacheHelper::KEY_SITEMAP);
    }

    public function getPages(Request $request)
    {
        return $this->pageCacheService->getRecords(CacheHelper::KEY_SITEMAP, $request);
    }

    public function getPagesLastPageNo()
    {
        return $this->pageCacheService->getLastPageNo(CacheHelper::KEY_SITEMAP);
    }
}
