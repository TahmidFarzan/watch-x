<?php

namespace App\Helpers;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;


class CacheServerHelper {
	public static function isConnected() {
		$connected = false;
        if(env("REDIS_ENABLED")){
            try {
                Redis::connection()->ping();
                $connected = true;
            }
            catch (Exception $ex) {
                $connected = false;
                Log::error("Redis is not connected: " . $ex->getMessage());
            }
        }

		return $connected;
	}

    public static function isExpiredCached($key)
    {
        if (self::isConnected()) {
            $ttl = Redis::ttl($key);

            // if ($ttl === -2) {
            //     return;
            // }

            if ($ttl <= 0) {
                self::clearCached(true, $key);
            }
        }
    }

    public static function clearAllCached($onlyExpired=true)
    {
        if (self::isConnected()) {
            if (!$onlyExpired) {
                Redis::flushAll();
                return;
            }

            $cursor = '0';
            do {
                [$cursor, $keys] = Redis::scan($cursor, ['MATCH' => '*', 'COUNT' => 100]);
                foreach ($keys as $key) {
                    $ttl = Redis::ttl($key);
                    if ($ttl <= 0) {
                        Redis::del($key);
                    }
                }
            } while ($cursor !== '0');
        }
    }

	public static function clearCached($onlyExpired=true, $key) {
		$isConnected = self::isConnected();

		if ($isConnected) {
			$cahcedRecords = Redis::get($key);
			if (!empty($cahcedRecords)) {
				if (!$onlyExpired) {
					Redis::del($key);
				}
				if ($onlyExpired) {
					$ttl = Redis::ttl($key);
					if (!($ttl > 0)) {
						Redis::del($key);
					}
				}
			}
		}
	}

    public static function clearCachedByPattern($onlyExpired=true, $pattern) {
        $isConnected = self::isConnected();

        if ($isConnected) {
            $keys = Redis::keys($pattern);

            foreach ($keys as $key) {
                if ($onlyExpired) {
                    $ttl = Redis::ttl($key);
                    if ($ttl <= 0) {
                        Redis::del($key);
                    }
                } else {
                    Redis::del($key);
                }
            }
        }
    }

    public static function keyGenerate($keyCode) {
        return Str::lower(Str::slug($keyCode));
    }

    public static function cachedData($key, $data, $expireTime = 86400) {
        $isConnected = self::isConnected();

        $key = self::keyGenerate($key);
        $keyTitle = Str::title(str_replace(['_', '-'], ' ', $key));

        if ($isConnected) {
            try {
                self::clearCached(false, false, $key);

                Redis::set($key, serialize($data));
                Redis::expire($key, $expireTime);
            } catch (Exception $ex) {
                Log::error("Failed to cache '{$keyTitle}' data in Redis: " . $ex->getMessage());
            }
        }
    }

    public static function getCachedData($key) {
        $cachedRecords = null;

        $isConnected = self::isConnected();
        $key = self::keyGenerate($key);

        $keyTitle = Str::title(str_replace(['_', '-'], ' ', $key));
        if ($isConnected) {
            try {
                self::isExpiredCached($key);
                $cachedRecords = Redis::get($key);
                if ($cachedRecords) {
                    $cachedRecords = unserialize($cachedRecords);
                }
            } catch (Exception $ex) {
                Log::error("Failed to retrieve cached '{$keyTitle}' from Redis: " . $ex->getMessage());
            }
        }

        return $cachedRecords;
    }
}
