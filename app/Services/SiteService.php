<?php
namespace App\Services;

use App\Helpers\CacheServerHelper;
use App\Helpers\ThemeHelper;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Theme;
use Staudenmeir\LaravelAdjacencyList\Eloquent\Builder as TreeQueryBuilder;

class SiteService
{
    public function themes()
    {
        $cacheKey = 'site:themes';

        $cacheTags = [
            'site',
            'site:themes',
        ];

        $cachedData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cachedData !== null) {
            return $cachedData;
        }

        $data = Theme::query()
            ->orderBy('id', 'asc')
            ->get();

        CacheServerHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }

    public function themeHeader()
    {
        $cacheKey = 'site:theme:header';

        $cacheTags = [
            'site',
            'site:theme',
            'site:theme:header',
        ];

        $cachedData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cachedData !== null) {
            return $cachedData;
        }
        $labels = [
            ThemeHelper::OPTION_GOOGLE_SEARCH_CONSOLE_HEADER,
            ThemeHelper::OPTION_GOOGLE_ANALYTIC_HEADER,
            ThemeHelper::OPTION_GOOGLE_TAG_MANAGER_HEADER,
        ];

        $data = Theme::query()->where('group', ThemeHelper::GROUP_APP)->whereIn('label', $labels)->get();

        CacheServerHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }

    public function themeBody()
    {
        $cacheKey = 'site:theme:body';

        $cacheTags = [
            'site',
            'site:theme',
            'site:theme:body',
        ];

        $cachedData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cachedData !== null) {
            return $cachedData;
        }

        $labels = [
            ThemeHelper::OPTION_GOOGLE_TAG_MANAGER_BODY,
        ];

        $data = Theme::query()->where('group', ThemeHelper::GROUP_APP)->whereIn('label', $labels)->get();

        CacheServerHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }

    public function getTopMenuTree(): array
    {
        $cacheKey = 'site:theme:topbar:menu-items';

        $cacheTags = [
            'site',
            'site:theme',
            'site:theme:topbars',
            'site:theme:topbar:menu-items',
        ];

        $cachedData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cachedData !== null) {
            return $cachedData;
        }

        $menu   = Menu::where('is_topbar', true)->where('is_active', true)->firstOrFail();

        $table  = (new MenuItem())->getTable();

        $tree = MenuItem::withQueryConstraint(
            function (TreeQueryBuilder $query) use ($table, $menu) {
                if ($menu->id) {
                    $query->where("{$table}.menu_id", $menu);
                }
            },
            function () {
                return MenuItem::tree()
                    ->orderBy('position', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();
            }
        )->toTree();

        $data = [
            'items'        => $tree,
            'total'        => $tree->count(),
            'current_page' => 1,
            'last_page'    => 1,
        ];

        CacheServerHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }

    public function getHeaderMenuTree(): array
    {
        $cacheKey = 'site:theme:header-menus:menu-items';

        $cacheTags = [
            'site',
            'site:theme',
            'site:theme:header-menus',
            'site:theme:header-menus:menu-items',
        ];

        $cachedData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cachedData !== null) {
            return $cachedData;
        }

        $menu   = Menu::where('is_header', true)->where('is_active', true)->firstOrFail();
        $table  = (new MenuItem())->getTable();

        $tree = MenuItem::withQueryConstraint(
            function (TreeQueryBuilder $query) use ($table, $menu) {
                if ($menu) {
                    $query->where("{$table}.menu_id", $menu->id);
                }
            },
            function () {
                return MenuItem::tree()
                    ->orderBy('position', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();
            }
        )->toTree();

        $data = [
            'items'        => $tree,
            'total'        => $tree->count(),
            'current_page' => 1,
            'last_page'    => 1,
        ];

        CacheServerHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }

    public function getFooterMenuTree(): array
    {
        $cacheKey = 'site:theme:footer-menus:menu-items';

        $cacheTags = [
            'site',
            'site:theme',
            'site:theme:footer-menus',
            'site:theme:footer-menus:menu-items',
        ];

        $cachedData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cachedData !== null) {
            return $cachedData;
        }

        $menu   = Menu::where('is_footer', true)->where('is_active', true)->firstOrFail();
        $table  = (new MenuItem())->getTable();

        $tree = MenuItem::withQueryConstraint(
            function (TreeQueryBuilder $query) use ($table, $menu) {
                if ($menu) {
                    $query->where("{$table}.menu_id", $menu->id);
                }
            },
            function () {
                return MenuItem::tree()
                    ->orderBy('position', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();
            }
        )->toTree();

        $data = [
            'items'        => $tree,
            'total'        => $tree->count(),
            'current_page' => 1,
            'last_page'    => 1,
        ];

        CacheServerHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }

}
