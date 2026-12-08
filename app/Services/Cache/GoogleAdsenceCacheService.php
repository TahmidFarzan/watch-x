<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\GoogleAdsence;

class GoogleAdsenceCacheService
{
    private int $cachedTTL = 300;

    public function isConnected(): bool
    {
        return CacheHelper::canUseTags() && CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheHelper::clearCachedByTag(CacheHelper::MODEL_GOOGLE_ADSENCE);
    }


    private function dbGoogleAdsencesByTypeAndPosition(string $type, string $position)
    {
        return GoogleAdsence::where('type', $type)->where('position', $position)->orderBy('position', 'asc')->get();
    }

    public function getGoogleAdsencesByTypeAndPosition(string $key, string $type, string $position, int | null $cachedTTL = null)
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_GOOGLE_ADSENCE, 'by-type-and-position', params: ['type' => $type, 'position' => $position]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_GOOGLE_ADSENCE);

        $records = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $records) {
            $records = $this->dbGoogleAdsencesByTypeAndPosition($type, $position);

            CacheHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $records;
    }
}
