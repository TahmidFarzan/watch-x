<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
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

    private function dbSettingByName(string $name): ?Setting
    {
        return Setting::where('name', $name)->first();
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

    public function getSettingByName(string $key, string $name, ?int $cachedTTL = null): ?Setting
    {
        $cacheKey  = CacheHelper::key($key, CacheHelper::MODEL_SETTING, 'by-name', ['name' => $name]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_SETTING);

        $record = CacheHelper::getCachedData($cacheKey, $cacheTags);

        if (! $record) {
            $record = $this->dbSettingByName($name);

            if ($record) {
                CacheHelper::cachedData(
                    $cacheKey,
                    $record,
                    $cachedTTL ?? $this->cachedTTL,
                    $cacheTags
                );
            }
        }

        return $record;
    }

    public function getThemeSetting(string $key, ?int $cachedTTL = null): ?Setting
    {
        return $this->getSettingByName(
            $key,
            SettingHelper::NAME_THEME_SETTING,
            $cachedTTL
        );
    }

    public function getGoogleSEOSetting(string $key, ?int $cachedTTL = null): ?Setting
    {
        return $this->getSettingByName(
            $key,
            SettingHelper::NAME_GOOGLE_SEO_SETTING,
            $cachedTTL
        );
    }

    public function getSettingForThemeGoogleAd(string $key, ?int $cachedTTL = null): array
    {
        $fullOptionKey = 'setting-by:' . SettingHelper::NAME_THEME_SETTING . ':option-key-by:' . SettingHelper::THEME_OPTION_GROUP_GOOGLE_AD;
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_SETTING, 'by-option-key', [
            'option_key' => $fullOptionKey,
        ]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_SETTING);

        $data = CacheHelper::getCachedData($cacheKey, $cacheTags);

        if (! $data) {
            $setting = $this->getThemeSetting($key, $cachedTTL);
            $group = $setting?->options[SettingHelper::THEME_OPTION_GROUP_GOOGLE_AD] ?? null;
            $data = is_array($group) ? $group : [];

            CacheHelper::cachedData(
                $cacheKey,
                $data,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $data;
    }
}
