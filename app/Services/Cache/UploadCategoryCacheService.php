<?php
namespace App\Services\Cache;

use App\Helpers\CacheServerHelper;
use App\Models\UploadCategory;

class UploadCategoryCacheService
{
    private int $cahedTime = 86400;
    private int $perPage   = 5000;

    protected string $mainTag = 'upload-category';

    public function isConnected()
    {
        return CacheServerHelper::isConnected();
    }

    /* -------------------------------------------------
     | CLEAR CACHE
     |-------------------------------------------------*/

    public function clearCached()
    {
        CacheServerHelper::clearCachedByTag([$this->mainTag, 'sitemap']);
        CacheServerHelper::clearCachedByTag([$this->mainTag, 'feed']);
    }

    /* -------------------------------------------------
     | DATABASE
     |-------------------------------------------------*/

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

    /* -------------------------------------------------
     | CACHE WRITE
     |-------------------------------------------------*/

    public function cachedRecords($key, $perPage = null, $page = 1)
    {
        CacheServerHelper::cachedData(
            "{$key}:upload-category:page:{$page}",
            $this->dbRecords($perPage, $page),
            $this->cahedTime,
            [$this->mainTag, $key]
        );
    }

    public function cachedRecordsCount($key)
    {
        CacheServerHelper::cachedData(
            "{$key}:upload-category:count",
            $this->dbRecordsCount(),
            $this->cahedTime,
            [$this->mainTag, $key]
        );
    }

    public function cachedLastPageNo($key)
    {
        CacheServerHelper::cachedData(
            "{$key}:upload-category:last-page-no",
            $this->dbLastPageNo(),
            $this->cahedTime,
            [$this->mainTag, $key]
        );
    }

    /* -------------------------------------------------
     | CACHE READ (WITH FALLBACK)
     |-------------------------------------------------*/

    public function recordsCount($key)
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
                $this->cahedTime,
                [$this->mainTag, $key]
            );
        }

        return $count;
    }

    public function lastPageNo($key)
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
                $this->cahedTime,
                [$this->mainTag, $key]
            );
        }

        return $lastPage;
    }

    public function records($key, $perPage = null, $page = 1)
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
                $this->cahedTime,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }
}
