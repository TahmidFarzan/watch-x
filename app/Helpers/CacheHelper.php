<?php

namespace App\Helpers;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use Illuminate\Http\Request;

class CacheHelper
{
    public const KEY_PAGE                        = 'page';
    public const KEY_PAGE_HOME                   = 'home';
    public const KEY_THEME                       = 'theme';
    public const KEY_THEMES                      = 'themes';
    public const KEY_PAGE_SECTION_POPULER        = 'populer';
    public const KEY_PAGE_SECTION_LATEST_ADDED   = 'latest-added';
    public const KEY_PAGE_SECTION_TRENDING       = 'trending';
    public const KEY_PAGE_SECTION_LATEST_RELEASE = 'latest-release';
    public const KEY_PAGE_SECTION_ALL            = 'all';
    public const KEY_PAGE_SECTION_FALLBACK       = 'fallback';
    public const KEY_GOOGLE_ADSENCE              = 'google-adsence';
    public const KEY_GROUP                       = 'group';
    public const KEY_LABEL                       = 'label';
    public const KEY_TYPE                        = 'type';
    public const KEY_POSITION                    = 'position';
    public const KEY_LAYOUT                      = 'layout';

    public const KEY_COUNT        = 'count';
    public const KEY_LATEST       = 'latest';
    public const KEY_LAST_PAGE_NO = 'last-page-no';
    public const KEY_PAGE_NO      = 'page-no';
    public const KEY_PER_PAGE     = 'per-page';
    public const KEY_MENU         = 'menu';

    public const KEY_BY_ID             = 'by:id';
    public const KEY_BY_SLUG           = 'by:slug';
    public const KEY_BY_SLUG_TREE      = 'by:slug-tree';
    public const KEY_BY_USE_AS         = 'by:use-as';
    public const KEY_BY_MENU_TYPE_CODE = 'by:menu-type-code';

    public const KEY_UPLOADS        = 'uploads';
    public const KEY_FILTERED       = 'filtered';
    public const KEY_FILTERED_LIMIT = 'filtered:limit';

    public const KEY_FALLBACK   = 'fallback';
    public const KEY_LIMIT      = 'limit';
    public const KEY_POOL_LIMIT = 'pool-limit';
    public const KEY_MENU_ITEM  = 'menu-item';

    public const KEY_SITEMAP          = 'sitemap';
    public const KEY_FEED             = 'feed';
    public const KEY_UPLOAD           = 'upload';
    public const KEY_UPLOAD_CATEGOERY = 'upload-category';
    public const KEY_UPLOAD_TAG       = 'upload-tag';

    public const TAG_PAGE             = 'page';
    public const TAG_SITEMAP          = 'sitemap';
    public const TAG_FEED             = 'feed';
    public const TAG_UPLOAD           = 'upload';
    public const TAG_UPLOAD_CATEGOERY = 'upload-category';
    public const TAG_UPLOAD_TAG       = 'upload-tag';
    public const TAG_THEME            = 'theme';
    public const TAG_MENU             = 'menu';
    public const TAG_GOOGLE_ADSENCE   = 'google-adsence';

    public static function cacheKeyGenerateSingleRecordById(string $key, string $secondKey, string|int $id): string
    {
        return self::baseKey($key, $secondKey) . ':' . self::KEY_BY_ID . ":{$id}";
    }

    public static function cacheKeyGenerateSingleRecordBySlug(string $key, string $secondKey, string $slug): string
    {
        return self::baseKey($key, $secondKey) . ':' . self::KEY_BY_SLUG . ":{$slug}";
    }

    public static function cacheKeyGenerateSingleRecordBySlugTree(string $key, string $secondKey, string $slugTree): string
    {
        $safeSlugTreeForCache = str_replace('/', '_', trim($slugTree, '/'));

        return self::baseKey($key, $secondKey) . ':' . self::KEY_BY_SLUG_TREE . ":{$safeSlugTreeForCache}";
    }

    public static function cacheKeyGenerateSingleRecordByUseAs(string $key, string $secondKey, string $useAs): string
    {
        return self::baseKey($key, $secondKey) . ':' . self::KEY_BY_USE_AS . ":{$useAs}";
    }

    public static function cacheKeyGenerateForLastPageNo(string $key, string $secondKey): string
    {
        return self::baseKey($key, $secondKey) . ':' . self::KEY_LAST_PAGE_NO;
    }

    public static function cacheKeyGenerateFallbackUpload(string $key, string $secondKey): string
    {
        return self::baseKey($key, $secondKey) . ':' . self::KEY_FALLBACK;
    }

    public static function cacheKeyGenerateForRecordsFilter(string $key, string $secondKey, Request $request): string
    {
        return self::baseKey($key, $secondKey) . self::requestHashSuffix($request);
    }

    public static function cacheKeyGenerateLatestUpload(string $key, string $secondKey, ?int $limit = null): string
    {
        $cacheKey = self::baseKey($key, $secondKey) . ':' . self::KEY_LATEST;

        if ($limit) {
            $cacheKey .= ':' . self::KEY_LIMIT . ":{$limit}";
        }

        return $cacheKey;
    }

    public static function cacheKeyGenerateUpload(string $key, string $secondKey, ?Request $request, UploadCategory|UploadTag|null $filterModel = null, ?int $perPage = null): string
    {
        $cacheKey = self::uploadFilterBaseKey($key, $secondKey, $filterModel, $request);

        if ($perPage) {
            $cacheKey .= ':' . self::KEY_PER_PAGE . "{$perPage}";
        }

        return $cacheKey;
    }

    public static function cacheKeyGenerateUploadLimit(string $key, string $secondKey, ?Request $request, UploadCategory|UploadTag|null $filterModel = null, ?int $limit = null): string
    {
        $cacheKey = self::uploadFilterBaseKey($key, $secondKey, $filterModel, $request);

        if ($limit) {
            $cacheKey .= ':' . self::KEY_LIMIT . "{$limit}";
        }

        return $cacheKey;
    }

    public static function cacheKeyGenerateSingleRecordByMenuTypeCode(string $key, string $secondKey, string $menuTypeCode): string
    {
        return self::baseKey($key, $secondKey) . ':' . self::KEY_BY_MENU_TYPE_CODE . ":{$menuTypeCode}";
    }

    public static function cacheKeyGenerateSingleMenuItemBySlug(string $key, string $secondKey, string $slug): string
    {
        return self::baseKey($key, $secondKey)
            . ':' . self::KEY_MENU_ITEM
            . ':' . self::KEY_BY_SLUG . ":{$slug}";
    }

    public static function cacheKeyGenerateSingleMenuItems(string $key, string $secondKey, Menu $menu, ?MenuItem $menuItem = null): string
    {
        $cacheKey = self::baseKey($key, $secondKey);

        if ($menu->id) {
            $cacheKey .= ':' . self::KEY_MENU . ":{$menu->slug}";
        }

        if ($menuItem?->id) {
            $cacheKey .= ':' . self::KEY_MENU_ITEM . ":{$menuItem->slug}";
        }

        $cacheKey .= ':' . self::KEY_MENU_ITEM;

        return $cacheKey;
    }

    public static function cacheKeyGenerateThemes(string $key, string $secondKey): string
    {
        return self::baseKey($key, $secondKey) . ':' . self::KEY_THEMES;
    }

    public static function cacheKeyGenerateThemesByGroupAndLabels(string $key, string $secondKey, string $group, array $labels): string
    {
        return self::baseKey($key, $secondKey)
            . ':' . self::KEY_GROUP . ":{$group}"
            . ':' . self::KEY_LABEL . ':' . implode(',', $labels)
            . ':' . self::KEY_THEMES;
    }

    public static function cacheKeyGenerateThemesByGroupAndLabel(string $key, string $secondKey, string $group, string $label): string
    {
        return self::baseKey($key, $secondKey)
            . ':' . self::KEY_GROUP . ":{$group}"
            . ':' . self::KEY_LABEL . ":{$label}"
            . ':' . self::KEY_THEME;
    }

    public static function cacheKeyGenerateGoogleAdsencesByTypeAndPosition(string $key, string $secondKey, string $type, string $position): string
    {
        return self::baseKey($key, $secondKey)
            . ':' . self::KEY_TYPE . ":{$type}"
            . ':' . self::KEY_POSITION . ":{$position}"
            . ':' . self::KEY_GOOGLE_ADSENCE;
    }

    private static function baseKey(string $key, string $secondKey): string
    {
        return "{$key}:{$secondKey}";
    }

    private static function uploadFilterBaseKey(string $key, string $secondKey, UploadCategory|UploadTag|null $filterModel, ?Request $request): string
    {
        $cacheKey = self::baseKey($key, $secondKey) . ':' . self::KEY_UPLOAD;

        if ($filterModel instanceof UploadCategory && $filterModel->id) {
            $cacheKey .= ':' . self::KEY_UPLOAD_CATEGOERY . ":{$filterModel->slug}";
        }

        if ($filterModel instanceof UploadTag && $filterModel->id) {
            $cacheKey .= ':' . self::KEY_UPLOAD_TAG . ":{$filterModel->slug}";
        }

        return $cacheKey . self::requestHashSuffix($request);
    }

    private static function requestHashSuffix(?Request $request): string
    {
        if (! $request?->input()) {
            return '';
        }

        $cacheData = $request->except([
            '_token',
        ]);

        ksort($cacheData);

        return ':' . md5(json_encode($cacheData));
    }
}
