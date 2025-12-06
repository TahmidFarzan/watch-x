<?php

namespace App\Services\Cache;

use App\Models\UploadCategory;
use App\Helpers\CacheServerHelper;

class UploadCategoryCacheService {
    private $cahedTime = 86400;
    private $perPage = 5000;

    public function isConnected() {
		return CacheServerHelper::isConnected();
	}

    public function clearCachedByByPattern() {
        foreach(["sitemap"] as $patternLast){
            CacheServerHelper::clearCachedByPattern(false,"*upload-category-{$patternLast}*");
        }
	}

    public function dbRecordsCount() {
		return UploadCategory::where("is_active",true)->count();
	}

    public function dbLastPageNo($perPage=null) {
        $perPage = $perPage ?? $this->perPage;
        $totalRecordsCount = self::dbRecordsCount();
        $lastPage = (int) ceil($totalRecordsCount / $perPage);
        return $lastPage;
	}

    private function dbRecords($perPage=null ,$page=1) {
        $perPage = $perPage ?? $this->perPage;
        return UploadCategory::where("is_active",true)->orderBy('id', 'asc')->paginate($perPage, ['*'], 'page', $page);
	}

    public function cachedRecords($cachedKey, $perPage=null, $page=1){
        $cahcedKey = " upload category {$cachedKey} page no {$page}";
        $records = self::dbRecords($perPage ,$page);
        CacheServerHelper::cachedData( $cahcedKey, $records, $this->cahedTime);
    }

    public function cachedRecordsCount($cachedKey){
        $cahcedKey = " upload category {$cachedKey} count";
        $count = self::dbRecordsCount();
        CacheServerHelper::cachedData( $cahcedKey, $count, $this->cahedTime);
    }

    public function cachedLastPageNo($cachedKey){
        $cahcedKey = " upload category {$cachedKey} last page no";
        $lastPageNo = self::dbLastPageNo(null);
        CacheServerHelper::cachedData( $cahcedKey, $lastPageNo, $this->cahedTime);
    }

    public function recordsCount($cachedKey) {
        $recordCount = null;
        $cahcedKey = " upload category {$cachedKey} count";

        $redisConnected = CacheServerHelper::isConnected();

        if($redisConnected){
            $recordCount = CacheServerHelper::getCachedData($cahcedKey);
            if(empty($recordCount)){
                $recordCount = self::dbRecordsCount();
                CacheServerHelper::cachedData( $cahcedKey, $recordCount, $this->cahedTime);
            }
        }

        if(!$redisConnected || (empty($recordCount) || ($recordCount == null)) ){
            $recordCount = self::dbRecordsCount();
        }

		return $recordCount;
	}

    public function lastPageNo($cachedKey) {
        $lastPageNo = null;
        $cahcedKey = " upload category {$cachedKey} last page no";
        $redisConnected = CacheServerHelper::isConnected();

        if($redisConnected){
            $lastPageNo = CacheServerHelper::getCachedData( $cahcedKey);
            if(empty( $lastPageNo)){
                $lastPageNo = self::dbLastPageNo(null);
                CacheServerHelper::cachedData( $cahcedKey, $lastPageNo, $this->cahedTime);
            }
        }

        if(!$redisConnected || (empty($lastPageNo) || ($lastPageNo == null)) ){
            $lastPageNo = self::dbLastPageNo(null);;
        }

		return $lastPageNo;
	}

    public function records($cachedKey, $perPage=null, $page=1) {
		$records = null;
        $cahcedKey = " upload category {$cachedKey} page no {$page}";

		$redisConnected = CacheServerHelper::isConnected();

		if ($redisConnected) {
			$records =  CacheServerHelper::getCachedData( $cahcedKey);

			if (empty($records)) {
                $records = self::dbRecords($perPage ,$page);
				CacheServerHelper::cachedData( $cahcedKey, $records, $this->cahedTime);
			}
		}
        if( !$redisConnected || ( empty($records) || ($records == null) )){
            $records = self::dbRecords($perPage ,$page);
        }
		return $records;
	}
}
