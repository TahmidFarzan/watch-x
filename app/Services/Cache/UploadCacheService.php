<?php
namespace App\Services\Cache;

use App\Helpers\CacheServerHelper;
use App\Models\Upload;

class UploadCacheService
{
    public $cahedTime   = 86400;
    public $perPage     = 5000;
    public $recordLimit = 1000;

    protected string $mainTag = 'upload';

    public function isConnected()
    {
        return CacheServerHelper::isConnected();
    }

    /* -------------------------------------------------
     | CLEAR CACHE
     |-------------------------------------------------*/

    public function clearCached()
    {
        CacheServerHelper::clearCachedByTag(['sitemap', $this->mainTag]);
        CacheServerHelper::clearCachedByTag(['feed', $this->mainTag]);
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
            "{$key}:upload:count",
            $this->dbRecordsCount(),
            $this->cahedTime,
            [$this->mainTag, $key]
        );
    }

    public function cachedRecordLastPageNo($key)
    {
        CacheServerHelper::cachedData(
            "{$key}:upload:last-page-no",
            $this->dbLastPageNo(),
            $this->cahedTime,
            [$this->mainTag, $key]
        );
    }

    public function cachedRecords($key, $perPage = null, $page = 1)
    {
        CacheServerHelper::cachedData(
            "{$key}:upload:page:{$page}",
            $this->dbRecords($perPage, $page),
            $this->cahedTime,
            [$this->mainTag, $key]
        );
    }

    public function cachedLatest($key)
    {
        CacheServerHelper::cachedData(
            "{$key}:upload:latest",
            $this->dbLatest(),
            $this->cahedTime,
            [$this->mainTag, 'feed']
        );
    }

    /* -------------------------------------------------
     | CACHE READ (WITH FALLBACK)
     |-------------------------------------------------*/

    public function recordsCount($key = null)
    {
        $cacheKey = "{$key}:upload:count";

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
        $cacheKey = "{$key}:upload:last-page-no";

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
        $cacheKey = "{$key}:upload:page:{$page}";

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

    public function latest($key, $recordLimit = null)
    {
        $cacheKey = "{$key}:upload:latest";

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, 'feed']
        );

        if ($records === null) {
            $records = $this->dbLatest($recordLimit);
            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $this->cahedTime,
                [$this->mainTag, 'feed']
            );
        }

        if ($recordLimit !== null) {
            $recordLimit = max($recordLimit, $this->recordLimit);
            $records     = collect($records)->take($recordLimit);
        }

        return $records;
    }
}
