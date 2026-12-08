<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Theme;

class ThemeCacheService
{
    private int $cachedTTL = 300;

    public function isConnected(): bool
    {
        return CacheHelper::canUseTags() && CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheHelper::clearCachedByTag(CacheHelper::MODEL_THEME);
    }

    private function dbThemes()
    {
        return Theme::orderBy('id', 'asc')->get();
    }

    private function dbThemesByGroupAndLabels(string $group, array $labels)
    {
        return Theme::where('group', $group)->whereIn('label', $labels)->orderBy('id', 'asc')->get();
    }

    private function dbThemeByGroupAndLabel(string $group, string $label)
    {
        return Theme::where('group', $group)->where('label', $label)->orderBy('id', 'desc')->firstOrFail();
    }

    public function getThemes(string $key, int | null $cachedTTL = null)
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_THEME, 'index');
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_THEME);

        $records = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $records) {
            $records = $this->dbThemes();

            CacheHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $records;
    }

    public function getThemesByGroupAndLabels(string $key, string $group, array $labels, int | null $cachedTTL = null)
    {
        sort($labels, SORT_STRING);
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_THEME, 'by-group-and-labels', params: ['group' => $group, 'labels' => $labels]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_THEME);

        $records = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $records) {
            $records = $this->dbThemesByGroupAndLabels($group, $labels);

            CacheHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $records;
    }

    public function getThemeByGroupAndLabel(string $key, string $group, string $label, int | null $cachedTTL = null)
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_THEME, 'by-group-and-label', params: ['group' => $group, 'label' => $label]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_THEME);

        $record = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $record) {
            $record = $this->dbThemeByGroupAndLabel($group, $label);

            CacheHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }
}
