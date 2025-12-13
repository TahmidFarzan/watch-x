<?php

namespace App\Services\Cache;

use App\Helpers\CacheServerHelper;
use App\Models\Upload;

class UploadCacheService
{
    public $cahedTime   = 86400;
    public $perPage     = 5000;
    public $recordLimit = 1000;

    protected array $baseTags = ['upload'];

    public function isConnected()
    {
        return CacheServerHelper::isConnected();
    }

    /* -------------------------------------------------
     | CLEAR CACHE
     |-------------------------------------------------*/

    public function clearCached()
    {
        CacheServerHelper::clearCachedByTag(['upload', 'sitemap']);
        CacheServerHelper::clearCachedByTag(['upload', 'feed']);
        CacheServerHelper::clearCachedByTag(['upload', 'public']);
    }

    /* -------------------------------------------------
     | DATABASE
     |-------------------------------------------------*/

    public function dbRecordsCount()
    {
        return Upload::where('is_active', true)->count();
    }

    public function dbLastPageNo($perPage = null)
    {
        $perPage = $perPage ?? $this->perPage;
        return (int) ceil($this->dbRecordsCount() / $perPage);
    }

    public function dbRecords($perPage = null, $page = 1)
    {
        $perPage = $perPage ?? $this->perPage;

        return Upload::where('is_active', true)
            ->orderBy('id', 'asc')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    public function dbLatest($recordLimit = null)
    {
        $uploads = Upload::where('is_active', true)
            ->orderBy('id', 'desc');

        if ($recordLimit !== null) {
            $recordLimit = max($recordLimit, $this->recordLimit);
            $uploads->take($recordLimit);
        }

        return $uploads->get();
    }

    /* -------------------------------------------------
     | CACHE WRITE
     |-------------------------------------------------*/

    public function cachedRecordsCount($key)
    {
        CacheServerHelper::cachedData(
            "upload {$key} count",
            $this->dbRecordsCount(),
            $this->cahedTime,
            ['upload', $key]
        );
    }

    public function cachedRecordLastPageNo($key)
    {
        CacheServerHelper::cachedData(
            "upload {$key} last page no",
            $this->dbLastPageNo(),
            $this->cahedTime,
            ['upload', $key]
        );
    }

    public function cachedRecords($key, $perPage = null, $page = 1)
    {
        CacheServerHelper::cachedData(
            "upload {$key} page {$page}",
            $this->dbRecords($perPage, $page),
            $this->cahedTime,
            ['upload', $key]
        );
    }

    public function cachedLatest($key)
    {
        CacheServerHelper::cachedData(
            "upload {$key} latest",
            $this->dbLatest(),
            $this->cahedTime,
            ['upload', 'feed']
        );
    }

    /* -------------------------------------------------
     | CACHE READ (WITH FALLBACK)
     |-------------------------------------------------*/

    public function recordsCount($key = null)
    {
        $cacheKey = "upload {$key} count";

        $count = CacheServerHelper::getCachedData(
            $cacheKey,
            ['upload', $key]
        );

        if ($count === null) {
            $count = $this->dbRecordsCount();
            CacheServerHelper::cachedData(
                $cacheKey,
                $count,
                $this->cahedTime,
                ['upload', $key]
            );
        }

        return $count;
    }

    public function lastPageNo($key)
    {
        $cacheKey = "upload {$key} last page no";

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            ['upload', $key]
        );

        if ($lastPage === null) {
            $lastPage = $this->dbLastPageNo();
            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $this->cahedTime,
                ['upload', $key]
            );
        }

        return $lastPage;
    }

    public function records($key, $perPage = null, $page = 1)
    {
        $cacheKey = "upload {$key} page {$page}";

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            ['upload', $key]
        );

        if ($records === null) {
            $records = $this->dbRecords($perPage, $page);
            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $this->cahedTime,
                ['upload', $key]
            );
        }

        return $records;
    }

    public function latest($key, $recordLimit = null)
    {
        $cacheKey = "upload {$key} latest";

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            ['upload', 'feed']
        );

        if ($records === null) {
            $records = $this->dbLatest($recordLimit);
            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $this->cahedTime,
                ['upload', 'feed']
            );
        }

        if ($recordLimit !== null) {
            $recordLimit = max($recordLimit, $this->recordLimit);
            $records = collect($records)->take($recordLimit);
        }

        return $records;
    }
}
