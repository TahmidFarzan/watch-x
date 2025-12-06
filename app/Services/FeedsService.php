<?php

namespace App\Services;

use App\Services\Cache\UploadCacheService;
use App\Models\UploadBrand;
use App\Models\UploadCategory;
use App\Models\UploadTag;

class FeedsService
{
    public UploadCacheService $uploadCacheService;

    public function __construct(UploadCacheService $uploadCacheService)
    {
        $this->uploadCacheService = $uploadCacheService;
    }

    public function viewContentType(string $feedType = 'rss'): string
    {
        return $feedType === 'rss' ? 'text/xml' : 'application/atom+xml';
    }

    public function category(string $slug): UploadCategory
    {
        return UploadCategory::where('is_active', true)->where('slug', $slug)->firstOrFail();
    }

    public function uploadTag(string $slug): UploadTag
    {
        return UploadTag::where('is_active', true)->where('slug', $slug)->firstOrFail();
    }

    public function latest()
    {
        return $this->uploadCacheService->latest('feed', null);
    }

    public function uploads()
    {
        return $this->latest();
    }
}
