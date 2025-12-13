<?php

namespace App\Services\Cache;

use App\Helpers\CacheServerHelper;
use App\Models\UploadCategory;

class UploadCategoryCacheService
{
    private int $cahedTime = 86400;
    private int $perPage   = 5000;

    protected array $baseTags = ['upload-category'];

    public function isConnected()
    {
        return CacheServerHelper::isConnected();
    }

    /* -------------------------------------------------
     | CLEAR CACHE
     |-------------------------------------------------*/

    public function clearCached()
    {
        CacheServerHelper::clearCachedByTag(['upload-category', 'sitemap']);
        CacheServerHelper::clearCachedByTag(['upload-category', 'public']);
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

    private function dbRecords($perPage = null, $page = 1)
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
            "upload category {$key} page {$page}",
            $this->dbRecords($perPage, $page),
            $this->cahedTime,
            ['upload-category', $key]
        );
    }

    public function cachedRecordsCount($key)
    {
        CacheServerHelper::cachedData(
            "upload category {$key} count",
            $this->dbRecordsCount(),
            $this->cahedTime,
            ['upload-category', $key]
        );
    }

    public function cachedLastPageNo($key)
    {
        CacheServerHelper::cachedData(
            "upload category {$key} last page no",
            $this->dbLastPageNo(),
            $this->cahedTime,
            ['upload-category', $key]
        );
    }

    /* -------------------------------------------------
     | CACHE READ (WITH FALLBACK)
     |-------------------------------------------------*/

    public function recordsCount($key)
    {
        $cacheKey = "upload category {$key} count";

        $count = CacheServerHelper::getCachedData(
            $cacheKey,
            ['upload-category', $key]
        );

        if ($count === null) {
            $count = $this->dbRecordsCount();
            CacheServerHelper::cachedData(
                $cacheKey,
                $count,
                $this->cahedTime,
                ['upload-category', $key]
            );
        }

        return $count;
    }

    public function lastPageNo($key)
    {
        $cacheKey = "upload category {$key} last page no";

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            ['upload-category', $key]
        );

        if ($lastPage === null) {
            $lastPage = $this->dbLastPageNo();
            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $this->cahedTime,
                ['upload-category', $key]
            );
        }

        return $lastPage;
    }

    public function records($key, $perPage = null, $page = 1)
    {
        $cacheKey = "upload category {$key} page {$page}";

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            ['upload-category', $key]
        );

        if ($records === null) {
            $records = $this->dbRecords($perPage, $page);
            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $this->cahedTime,
                ['upload-category', $key]
            );
        }

        return $records;
    }
}
