<?php

namespace App\Services\Cache;

use App\Helpers\CacheServerHelper;
use App\Models\UploadTag;

class UploadTagCacheService
{
    private int $cahedTime = 86400;
    private int $perPage   = 5000;

    protected array $baseTags = ['upload-tag'];

    public function isConnected()
    {
        return CacheServerHelper::isConnected();
    }

    /* -------------------------------------------------
     | CLEAR CACHE
     |-------------------------------------------------*/

    public function clearCached()
    {
        CacheServerHelper::clearCachedByTag(['upload-tag', 'sitemap']);
        CacheServerHelper::clearCachedByTag(['upload-tag', 'public']);
    }

    /* -------------------------------------------------
     | DATABASE
     |-------------------------------------------------*/

    public function dbRecordsCount()
    {
        return UploadTag::where('is_active', true)->count();
    }

    public function dbLastPageNo($perPage = null)
    {
        $perPage = $perPage ?? $this->perPage;
        return (int) ceil($this->dbRecordsCount() / $perPage);
    }

    private function dbRecords($perPage = null, $page = 1)
    {
        $perPage = $perPage ?? $this->perPage;

        return UploadTag::where('is_active', true)
            ->orderBy('id', 'asc')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    /* -------------------------------------------------
     | CACHE WRITE
     |-------------------------------------------------*/

    public function cachedRecords($key, $perPage = null, $page = 1)
    {
        CacheServerHelper::cachedData(
            "upload tag {$key} page {$page}",
            $this->dbRecords($perPage, $page),
            $this->cahedTime,
            ['upload-tag', $key]
        );
    }

    public function cachedRecordsCount($key)
    {
        CacheServerHelper::cachedData(
            "upload tag {$key} count",
            $this->dbRecordsCount(),
            $this->cahedTime,
            ['upload-tag', $key]
        );
    }

    public function cachedLastPageNo($key)
    {
        CacheServerHelper::cachedData(
            "upload tag {$key} last page no",
            $this->dbLastPageNo(),
            $this->cahedTime,
            ['upload-tag', $key]
        );
    }

    /* -------------------------------------------------
     | CACHE READ (WITH FALLBACK)
     |-------------------------------------------------*/

    public function recordsCount($key)
    {
        $cacheKey = "upload tag {$key} count";

        $count = CacheServerHelper::getCachedData(
            $cacheKey,
            ['upload-tag', $key]
        );

        if ($count === null) {
            $count = $this->dbRecordsCount();
            CacheServerHelper::cachedData(
                $cacheKey,
                $count,
                $this->cahedTime,
                ['upload-tag', $key]
            );
        }

        return $count;
    }

    public function lastPageNo($key)
    {
        $cacheKey = "upload tag {$key} last page no";

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            ['upload-tag', $key]
        );

        if ($lastPage === null) {
            $lastPage = $this->dbLastPageNo();
            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $this->cahedTime,
                ['upload-tag', $key]
            );
        }

        return $lastPage;
    }

    public function records($key, $perPage = null, $page = 1)
    {
        $cacheKey = "upload tag {$key} page {$page}";

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            ['upload-tag', $key]
        );

        if ($records === null) {
            $records = $this->dbRecords($perPage, $page);
            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $this->cahedTime,
                ['upload-tag', $key]
            );
        }

        return $records;
    }
}
