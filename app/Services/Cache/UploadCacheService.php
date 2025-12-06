<?php
namespace App\Services\Cache;

use App\Helpers\CacheServerHelper;
use App\Models\Upload;

class UploadCacheService
{
    public $cahedTime   = 86400;
    public $perPage     = 5000;
    public $recordLimit = 1000;

    public function isConnected()
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCachedByByPattern()
    {
        foreach (["sitemap", "feed", "public"] as $patternLast) {
            CacheServerHelper::clearCachedByPattern(false, "*tag-{$patternLast}*");
        }
    }

    public function dbRecordsCount()
    {
        return Upload::where("is_active", true)->count();
    }

    public function dbLastPageNo($perPage = null)
    {
        $perPage           = $perPage ?? $this->perPage;
        $totalRecordsCount = self::dbRecordsCount();
        $lastPage          = (int) ceil($totalRecordsCount / $perPage);
        return $lastPage;
    }

    public function dbRecords($perPage = null, $page = 1)
    {
        $perPage = $perPage ?? $this->perPage;
        return Upload::where("is_active", true)->orderBy('id', 'asc')->paginate($perPage, ['*'], 'page', $page);
    }

    public function dbLatest($recordLimit = null)
    {
        $currentDate = now();
        $startDate   = $currentDate->copy()->subDays(3);
        $uploads    = Upload::where("is_active", true)->orderBy("id", "desc");
        if (! ($recordLimit == null)) {
            $recordLimit = ($recordLimit < self::$recordLimit) ? self::$recordLimit : $recordLimit;
            $uploads    = $uploads->take($recordLimit);
        }
        $uploads = $uploads->get();
        return $uploads;
    }

    public function cachedRecordsCount($cachedKey)
    {
        $cachedKey = " upload {$cachedKey} count";
        $count     = self::dbRecordsCount();
        CacheServerHelper::cachedData($cachedKey, $count, $this->cahedTime);
    }

    public function cachedRecordLastPageNo($cachedKey)
    {
        $cachedKey  = " upload {$cachedKey} last page no";
        $lastPageNo = self::dbLastPageNo(null);
        CacheServerHelper::cachedData($cachedKey, $lastPageNo, $this->cahedTime);
    }

    public function cachedRecords($cachedKey, $perPage = null, $page = 1)
    {
        $cachedKey = " upload {$cachedKey} page no {$page}";
        $records   = self::dbRecords($perPage, $page);
        CacheServerHelper::cachedData($cachedKey, $records, $this->cahedTime);
    }

    public function cachedLatest($cachedKey)
    {
        $cachedKey = " upload {$cachedKey} latest uploads";
        $records   = self::dbLatest(null);
        CacheServerHelper::cachedData($cachedKey, $records, $this->cahedTime);
    }

    public function recordsCount($cachedKey = null)
    {
        $count          = null;
        $cachedKey      = " upload {$cachedKey} count";
        $redisConnected = CacheServerHelper::isConnected();

        if ($redisConnected) {
            $count = CacheServerHelper::getCachedData($cachedKey);
            if (empty($count)) {
                $count = self::dbRecordsCount();
                CacheServerHelper::cachedData($cachedKey, $count, $this->cahedTime);
            }
        }

        if (! $redisConnected || (empty($count) || ($count == null))) {
            $count = self::dbRecordsCount();
        }

        return $count;
    }

    public function lastPageNo($cachedKey)
    {
        $lastPageNo     = null;
        $cachedKey      = " upload {$cachedKey} last page no";
        $redisConnected = CacheServerHelper::isConnected();

        if ($redisConnected) {
            $lastPageNo = CacheServerHelper::getCachedData($cachedKey);
            if (empty($lastPageNo)) {
                $lastPageNo = self::dbLastPageNo(null);
                CacheServerHelper::cachedData($cachedKey, $lastPageNo, $this->cahedTime);
            }
        }

        if (! $redisConnected || (empty($lastPageNo) || ($lastPageNo == null))) {
            $lastPageNo = self::dbLastPageNo(null);
        }

        return $lastPageNo;
    }

    public function records($cachedKey, $perPage = null, $page = 1)
    {
        $records        = null;
        $cachedKey      = " upload {$cachedKey} page no {$page}";
        $redisConnected = CacheServerHelper::isConnected();

        if ($redisConnected) {
            $records = CacheServerHelper::getCachedData($cachedKey);

            if (empty($records)) {
                $records = self::dbRecords($perPage, $page);
                CacheServerHelper::cachedData($cachedKey, $records, $this->cahedTime);
            }
        }
        if (! $redisConnected || (empty($records) || ($records == null))) {
            $records = self::dbRecords($perPage, $page);
        }
        return $records;
    }

    public function latest($cachedKey, $recordLimit = null)
    {
        $records        = null;
        $cachedKey      = " upload {$cachedKey} latest uploads";
        $redisConnected = CacheServerHelper::isConnected();

        if ($redisConnected) {
            $records = CacheServerHelper::getCachedData($cachedKey);

            if (empty($records)) {
                $records = self::dbLatest($recordLimit);
                CacheServerHelper::cachedData($cachedKey, $records, $this->cahedTime);
            }

            if (! empty($records)) {
                $recordLimit = ($recordLimit > self::$recordLimit) ? $recordLimit : self::$recordLimit;
                $records     = collect($records)->take($recordLimit);
            }
        }
        if (! $redisConnected || (empty($records) || ($records == null))) {
            $records = self::dbLatest($recordLimit);
        }
        return $records;
    }
}
