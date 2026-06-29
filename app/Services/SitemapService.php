<?php
namespace App\Services;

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
        $page = $request->query('page', 1);
        return $this->uploadCategoryCacheService->records('sitemap', null, $page);
    }

    public function getUploadCategoriesLastPageNo()
    {
        return $this->uploadCategoryCacheService->lastPageNo('sitemap');
    }

    public function getUploadTags(Request $request)
    {
        $page = $request->query('page', 1);
        return $this->uploadTagCacheService->records('sitemap', null, $page);
    }

    public function getUploadTagsLastPageNo()
    {
        return $this->uploadTagCacheService->lastPageNo('sitemap');
    }

    public function getUploads(Request $request)
    {
        $page = $request->query('page', 1);
        return $this->uploadCacheService->records('sitemap', null, $page);
    }

    public function getUploadsLastPageNo()
    {
        return $this->uploadCacheService->lastPageNo('sitemap');
    }

    public function latestUploads()
    {
        return $this->uploadCacheService->latest('sitemap');
    }

    public function getPages(Request $request)
    {
        return $this->pageCacheService->pages("sitemap", $request->input());
    }

    public function getPagesLastPageNo(Request $request)
    {
        return $this->pageCacheService->lastPageNo("sitemap", $request->input());
    }
}
