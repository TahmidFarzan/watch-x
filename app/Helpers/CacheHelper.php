<?php
namespace App\Helpers;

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
    public const PAGE_NO          = 'page-no';

    public const KEY_BY_ID_OR_SLUG = 'by:id-or-slug';
    public const KEY_BY_SLUG_TREE  = 'by:slug-tree';
    public const KEY_BY_USE_AS     = 'by:use-as';

    public const KEY_UPLOADS        = 'uploads';
    public const KEY_FILTERED       = 'filtered';
    public const KEY_FILTERED_LIMIT = 'filtered:limit';

    public const KEY_FALLBACK    = 'fallback';
    public const KEY_LIMIT       = 'limit';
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
}
