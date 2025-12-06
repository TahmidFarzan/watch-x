<?php
namespace App\Services;

use App\Services\Cache\UploadCacheService;

use App\Services\Cache\UploadCategoryCacheService;
use Illuminate\Http\Request;

class SitemapService
{
    protected UploadCacheService $uploadCacheService;
    protected UploadCategoryCacheService $uploadCategoryCacheService;

    public function __construct(
        UploadCategoryCacheService $uploadCategoryCacheService,
        UploadCacheService $uploadCacheService
    ) {
        $this->uploadCategoryCacheService = $uploadCategoryCacheService;
        $this->uploadCacheService = $uploadCacheService;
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
}
