<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\UploadCategory;

class UploadCategoryCacheService
{
    private int $perPage   = 5000;

    private $cachedTTLOneDayInSecond   = 86400;
    private $cachedTTLThreeMinInSecond = 300;

    protected string $mainTag = CacheHelper::TAG_UPLOAD_CATEGOERY;

    public function isConnected()
    {
        return CacheServerHelper::isConnected();
    }


    public function clearCached()
    {
        CacheServerHelper::clearCachedByTag([$this->mainTag, CacheHelper::KEY_SITEMAP]);
        CacheServerHelper::clearCachedByTag([$this->mainTag, CacheHelper::TAG_FEED]);
        CacheServerHelper::clearCachedByTag([$this->mainTag, CacheHelper::TAG_PAGE]);
    }

    public function dbRecordsCount()
    {
        return UploadCategory::where('is_active', true)->count();
    }

    public function dbLastPageNo($perPage = null)
    {
        $perPage = $perPage ?? $this->perPage;
        return (int) ceil($this->dbRecordsCount() / $perPage);
    }

    public function dbRecords($perPage = null, $page = 1)
    {
        $perPage = $perPage ?? $this->perPage;

        return UploadCategory::where('is_active', true)
            ->orderBy('id', 'asc')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    public function dbRecordBySlugTree(string $slugTree)
    {
        return UploadCategory::with([
            'parent',
            'bloodline',
        ])->where('is_active', true)->where("slug_tree", $slugTree)->firstOrFail();
    }

    public function dbRecordBySlugOrId(string $slugOrId)
    {
        return UploadCategory::with([
            'parent',
            'bloodline',
        ])->where('is_active', true)->where("slug", $slugOrId)->orWhere("id", $slugOrId)->firstOrFail();
    }


    public function cachedRecords(string $key, $perPage = null, $page = 1)
    {
        CacheServerHelper::cachedData(
            "{$key}:upload-category:page:{$page}",
            $this->dbRecords($perPage, $page),
            $this->cachedTTLOneDayInSecond,
            [$this->mainTag, $key]
        );
    }

    public function cachedRecordsCount(string $key)
    {
        CacheServerHelper::cachedData(
            "{$key}:upload-category:count",
            $this->dbRecordsCount(),
            $this->cachedTTLOneDayInSecond,
            [$this->mainTag, $key]
        );
    }

    public function cachedLastPageNo(string $key)
    {
        CacheServerHelper::cachedData(
            "{$key}:upload-category:last-page-no",
            $this->dbLastPageNo(),
            $this->cachedTTLOneDayInSecond,
            [$this->mainTag, $key]
        );
    }

    public function recordsCount(string $key)
    {
        $cacheKey = "{$key}:upload-category:count";

        $count = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($count === null) {
            $count = $this->dbRecordsCount();
            CacheServerHelper::cachedData(
                $cacheKey,
                $count,
                $this->cachedTTLOneDayInSecond,
                [$this->mainTag, $key]
            );
        }

        return $count;
    }

    public function lastPageNo(string $key)
    {
        $cacheKey = "{$key}:upload-category:last-page-no";

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($lastPage === null) {
            $lastPage = $this->dbLastPageNo();
            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $this->cachedTTLOneDayInSecond,
                [$this->mainTag, $key]
            );
        }

        return $lastPage;
    }

    public function records(string $key, $perPage = null, $page = 1)
    {
        $cacheKey = "{$key}:upload-category:page:{$page}";

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($records === null) {
            $records = $this->dbRecords($perPage, $page);
            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $this->cachedTTLOneDayInSecond,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function recordBySlugTree(string $key, string $slugTree, int $cachedTTL): UploadCategory
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMinInSecond;

        $safeSlugTreeForCache = str_replace('/', '_', trim($slugTree, '/'));

        $cacheKey = "{$key}:upload-category:by-slug-tree:{$safeSlugTreeForCache}";

        $cacheTags = [
            $this->mainTag,
            $key,
            "{$this->mainTag}:{$safeSlugTreeForCache}",
        ];
        $record = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($record == null) {
            $record = $this->dbRecordBySlugTree($slugTree);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTLThreeMinInSecond,
                $cacheTags
            );
        }

        return $record;
    }

    public function recordBySlugOrId(string $key, string $slugOrId, int $cachedTTL): UploadCategory
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMinInSecond;

        $cacheKey = "{$key}:upload-category:by-slug-or-id:{$slugOrId}";

        $cacheTags = [
            $this->mainTag,
            $key,
            "{$this->mainTag}:{$slugOrId}",
        ];
        $record = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($record == null) {
            $record = $this->dbRecordBySlugOrId($slugOrId);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTLThreeMinInSecond,
                $cacheTags
            );
        }

        return $record;
    }

    public function recordDescendantIds(UploadCategory $record): array
    {
        return $record->descendantsAndSelf()->where('is_active', true)->pluck('id')->toArray();
    }
}
