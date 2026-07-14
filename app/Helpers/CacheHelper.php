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

    public static function cacheKeyGenerateSingleRecordById(string $key, string $secondKey, string | int $id)
    {
        return "{$key}:{$secondKey}:" . CacheHelper::KEY_BY_ID . ":{$id}";
    }

    public static function cacheKeyGenerateSingleRecordBySlug(string $key, string $secondKey, string $slug)
    {
        return "{$key}:{$secondKey}:" . CacheHelper::KEY_BY_SLUG . ":{$slug}";
    }

    public static function cacheKeyGenerateSingleRecordBySlugTree(string $key, string $secondKey, string $slugTree)
    {
        $safeSlugTreeForCache = str_replace('/', '_', trim($slugTree, '/'));
        return "{$key}:{$secondKey}:" . CacheHelper::KEY_BY_SLUG_TREE . ":{$safeSlugTreeForCache}";
    }

    public static function cacheKeyGenerateSingleRecordByUseAs(string $key, string $secondKey, string $useAs)
    {
        return "{$key}:{$secondKey}:" . CacheHelper::KEY_BY_USE_AS . ":{$useAs}";
    }

    public static function cacheKeyGenerateForLastPageNo(string $key, string $secondKey)
    {
        return "{$key}:{$secondKey}:" . CacheHelper::KEY_LAST_PAGE_NO;
    }

    public static function cacheKeyGenerateFallbackUpload(string $key, string $secondKey)
    {
        return "{$key}:{$secondKey}:" . CacheHelper::KEY_FALLBACK;
    }

    public static function cacheKeyGenerateForRecordsFilter(string $key, string $secondKey, Request $request)
    {
        $cacheKey = "{$key}:{$secondKey}";
        if ($request->input()) {
            $cacheData = $request->except([
                '_token',
            ]);

            ksort($cacheData);

            $cacheKey .= ":" . md5(json_encode($cacheData));
        }
        return $cacheKey;
    }

    public static function cacheKeyGenerateLatestUpload(string $key, string $secondKey, int | null $limit = null)
    {
        $cacheKey = "{$key}:{$secondKey}:" . CacheHelper::KEY_LATEST;

        if ($limit) {
            $cacheKey .= ":" . CacheHelper::KEY_LIMIT . ":{$limit}";
        }
        return $cacheKey;
    }

    public static function cacheKeyGenerateUpload(string $key, string $secondKey, Request | null $request, UploadCategory | UploadTag | null $filterModel = null, int | null $perPage = null)
    {
        $cacheKey = "{$key}:{$secondKey}";
        $cacheKey .= ":" . CacheHelper::KEY_UPLOAD;

        if ($filterModel instanceof UploadCategory && $filterModel && $filterModel?->id) {
            $cacheKey .= ":" . CacheHelper::KEY_UPLOAD_CATEGOERY . ":{$filterModel?->slug}";
        }

        if ($filterModel instanceof UploadTag && $filterModel && $filterModel?->id) {
            $cacheKey .= ":" . CacheHelper::KEY_UPLOAD_TAG . ":{$filterModel?->slug}";
        }

        if ($request->input()) {
            $cacheData = $request->except([
                '_token',
            ]);

            ksort($cacheData);

            $cacheKey .= ":" . md5(json_encode($cacheData));
        }

        if ($perPage) {

            $cacheKey .= ":" . CacheHelper::KEY_PER_PAGE . "{$perPage}";
        }
        return $cacheKey;
    }

    public static function cacheKeyGenerateUploadLimit(string $key, string $secondKey, Request | null $request, UploadCategory | UploadTag | null $filterModel = null, int | null $limit = null)
    {
        $cacheKey = "{$key}:{$secondKey}";
        $cacheKey .= ":" . CacheHelper::KEY_UPLOAD;

        if ($filterModel instanceof UploadCategory && $filterModel && $filterModel?->id) {
            $cacheKey .= ":" . CacheHelper::KEY_UPLOAD_CATEGOERY . ":{$filterModel?->slug}";
        }

        if ($filterModel instanceof UploadTag && $filterModel && $filterModel?->id) {
            $cacheKey .= ":" . CacheHelper::KEY_UPLOAD_TAG . ":{$filterModel?->slug}";
        }

        if ($request->input()) {
            $cacheData = $request->except([
                '_token',
            ]);

            ksort($cacheData);

            $cacheKey .= ":" . md5(json_encode($cacheData));
        }

        if ($limit) {

            $cacheKey .= ":" . CacheHelper::KEY_LIMIT . "{$limit}";
        }
        return $cacheKey;
    }

    public static function cacheKeyGenerateSingleRecordByMenuTypeCode(string $key, string $secondKey, string $menuTypeCode)
    {
        $cacheKey = "{$key}:{$secondKey}";

        $cacheKey .= ":" . CacheHelper::KEY_BY_MENU_TYPE_CODE . ":{$menuTypeCode}";

        return $cacheKey;
    }

    public static function cacheKeyGenerateSingleMenuItemBySlug(string $key, string $secondKey, string $slug)
    {
        $cacheKey = "{$key}:{$secondKey}";

        $cacheKey .= ":" . CacheHelper::KEY_MENU_ITEM;

        $cacheKey .= ":" . CacheHelper::KEY_BY_SLUG . ":{$slug}";

        return $cacheKey;
    }

    public static function cacheKeyGenerateSingleMenuItems(string $key, string $secondKey, Menu $menu, MenuItem | null $menuItem = null)
    {
        $cacheKey = "{$key}:{$secondKey}";

        if ($menu && $menu?->id) {
            $cacheKey .= ":" . CacheHelper::KEY_MENU . ":{$menu?->slug}";
        }

        if ($menuItem && $menuItem?->id) {
            $cacheKey .= ":" . CacheHelper::KEY_MENU_ITEM . ":{$menuItem?->slug}";
        }

        $cacheKey .= ":" . CacheHelper::KEY_MENU_ITEM;

        return $cacheKey;
    }

    public static function cacheKeyGenerateThemes(string $key, string $secondKey)
    {
        $cacheKey = "{$key}:{$secondKey}";

        $cacheKey .= ":" . CacheHelper::KEY_THEMES;

        return $cacheKey;
    }

    public static function cacheKeyGenerateThemesByGroupAndLabels(string $key, string $secondKey, string $group, array $labels)
    {
        $cacheKey = "{$key}:{$secondKey}";

        $cacheKey .= ":" . CacheHelper::KEY_GROUP . ":{$group}";

        $cacheKey .= ":" . CacheHelper::KEY_LABEL . ":" . (
            is_array($labels) ? implode(",", $labels) : $labels
        );

        $cacheKey .= ":" . CacheHelper::KEY_THEMES;

        return $cacheKey;
    }

    public static function cacheKeyGenerateThemesByGroupAndLabel(string $key, string $secondKey, string $group, string $label)
    {
        $cacheKey = "{$key}:{$secondKey}";

        $cacheKey .= ":" . CacheHelper::KEY_GROUP . ":{$group}";
        $cacheKey .= ":" . CacheHelper::KEY_LABEL . ":{$label}";

        $cacheKey .= ":" . CacheHelper::KEY_THEME;

        return $cacheKey;
    }

    public static function cacheKeyGenerateGoogleAdsencesByTypeAndPosition(string $key, string $secondKey, string $type, string $position)
    {
        $cacheKey = "{$key}:{$secondKey}";

        $cacheKey .= ":" . CacheHelper::KEY_TYPE . ":{$type}";
        $cacheKey .= ":" . CacheHelper::KEY_POSITION . ":{$position}";

        $cacheKey .= ":" . CacheHelper::KEY_GOOGLE_ADSENCE;

        return $cacheKey;
    }

}
