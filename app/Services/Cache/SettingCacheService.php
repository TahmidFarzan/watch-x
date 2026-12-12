<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\SettingHelper;
use App\Models\Setting;
use Illuminate\Support\Collection;

class SettingCacheService
{
    private int $cachedTTL = 300;

    public function isConnected(): bool
    {
        return CacheHelper::canUseTags();
    }

    public static function clearCached(): void
    {
        CacheHelper::clearCachedByTag(CacheHelper::MODEL_SETTING);
    }

    private function dbSettings(): Collection
    {
        return Setting::orderBy('id', 'asc')->get();
    }

    private function dbSettingByName(string $name): Setting
    {
        $setting = Setting::where('name', $name)->orderBy('id', 'desc')->first();

        if ($setting) {
            return $setting;
        }

        return Setting::create([
            'name'    => $name,
            'options' => $name === SettingHelper::NAME_GOOGLE_ADS_SETTING
                ? SettingHelper::wrappedGoogleAdsOptions()
                : SettingHelper::wrappedThemeOptions(),
        ]);
    }

    public function getSettings(string $key, ?int $cachedTTL = null): Collection
    {
        $cacheKey  = CacheHelper::key($key, CacheHelper::MODEL_SETTING, 'all');
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_SETTING);

        $records = CacheHelper::getCachedData($cacheKey, $cacheTags);

        if (! $records) {
            $records = $this->dbSettings();

            CacheHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $records;
    }

    public function getSettingByName(string $key, string $name, ?int $cachedTTL = null): Setting
    {
        $cacheKey  = CacheHelper::key($key, CacheHelper::MODEL_SETTING, 'by-name', params: ['name' => $name]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_SETTING);

        $record = CacheHelper::getCachedData($cacheKey, $cacheTags);

        if (! $record) {
            $record = $this->dbSettingByName($name);

            CacheHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }

    public function getThemeSetting(string $key, ?int $cachedTTL = null): Setting
    {
        return $this->getSettingByName(
            $key,
            SettingHelper::NAME_THEME_SETTING,
            $cachedTTL
        );
    }

    public function getGoogleAdsSetting(string $key, ?int $cachedTTL = null): Setting
    {
        return $this->getSettingByName(
            $key,
            SettingHelper::NAME_GOOGLE_ADS_SETTING,
            $cachedTTL
        );
    }
}
