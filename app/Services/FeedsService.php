<?php

namespace App\Services;

use App\Helpers\CacheHelper;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use App\Services\Cache\UploadCacheService;
use App\Services\Cache\UploadCategoryCacheService;
use App\Services\Cache\UploadTagCacheService;
use Illuminate\Database\Eloquent\Collection;

class FeedsService
{
    private UploadCacheService $uploadCacheService;
    private UploadTagCacheService $uploadTagCacheService;
    private UploadCategoryCacheService $uploadCategoryCacheService;

    public function __construct(UploadCacheService $uploadCacheService, UploadCategoryCacheService $uploadCategoryCacheService, UploadTagCacheService $uploadTagCacheService)
    {
        $this->uploadCacheService         = $uploadCacheService;
        $this->uploadCategoryCacheService = $uploadCategoryCacheService;
        $this->uploadTagCacheService      = $uploadTagCacheService;
    }

    public function viewContentType(string $feedType = 'rss'): string
    {
        return $feedType === 'rss' ? 'text/xml' : 'application/atom+xml';
    }

    public function category(string $slug): UploadCategory
    {
        return $this->uploadCategoryCacheService->getRecordBySlug(CacheHelper::SCOPE_FEED, $slug);
    }

    public function uploadTag(string $slug): UploadTag
    {
        return $this->uploadTagCacheService->getRecordBySlug(CacheHelper::SCOPE_FEED, $slug);
    }

    public function latest(): Collection
    {
        return $this->uploadCacheService->getLatest(CacheHelper::SCOPE_FEED);
    }

    public function uploads(): Collection
    {
        return $this->latest();
    }
}
