<?php
namespace App\Helpers;

use App\Models\UploadCategory;
use App\Models\UploadTag;
use Illuminate\Http\Request;

class CacheHelper
{
    public const KEY_PAGE                        = 'page';
    public const KEY_PAGE_HOME                   = 'home';
    public const KEY_PAGE_SECTION_POPULER        = 'populer';
    public const KEY_PAGE_SECTION_LATEST_ADDED   = 'latest-added';
    public const KEY_PAGE_SECTION_TRENDING       = 'trending';
    public const KEY_PAGE_SECTION_LATEST_RELEASE = 'latest-release';
    public const KEY_PAGE_SECTION_ALL            = 'all';
    public const KEY_PAGE_SECTION_FALLBACK       = 'fallback';

    public const KEY_COUNT        = 'count';
    public const KEY_LATEST       = 'latest';
    public const KEY_LAST_PAGE_NO = 'last-page-no';
    public const KEY_PAGE_NO          = 'page-no';
    public const KEY_PER_PAGE        = 'per-page';

    public const KEY_BY_ID        = 'by:id';
    public const KEY_BY_SLUG      = 'by:slug';
    public const KEY_BY_SLUG_TREE = 'by:slug-tree';
    public const KEY_BY_USE_AS    = 'by:use-as';

    public const KEY_UPLOADS        = 'uploads';
    public const KEY_FILTERED       = 'filtered';
    public const KEY_FILTERED_LIMIT = 'filtered:limit';

    public const KEY_FALLBACK   = 'fallback';
    public const KEY_LIMIT      = 'limit';
    public const KEY_POOL_LIMIT = 'pool-limit';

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

}
