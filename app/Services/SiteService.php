<?php
namespace App\Services;

use App\Helpers\CacheServerHelper;
use App\Helpers\GoogleAdsenceHelper;
use App\Helpers\MenuHelper;
use App\Helpers\ThemeHelper;
use App\Models\GoogleAdsence;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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

        $data = Theme::select([
            'group',
            'label',
            'type',
            'value',
            'slug',
        ])->orderBy('id', 'asc')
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

        $data = Theme::select([
            'group',
            'label',
            'type',
            'value',
            'slug',
        ])->where('group', ThemeHelper::GROUP_APP)->whereIn('label', $labels)->get();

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

        $data = Theme::select([
            'group',
            'label',
            'type',
            'value',
            'slug',
        ])->where('group', ThemeHelper::GROUP_APP)->whereIn('label', $labels)->get();

        CacheServerHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }

    public function themeGoogleAdCLientId()
    {
        $cacheKey = 'site:theme:google:ad-client-id';

        $cacheTags = [
            'site',
            'site:theme',
            'site:theme:google',
        ];

        $cachedData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cachedData !== null) {
            return $cachedData;
        }

        $data = Theme::select([
            'group',
            'label',
            'type',
            'value',
            'slug',
        ])->where('group', ThemeHelper::GROUP_APP)->where('label', ThemeHelper::OPTION_GOOGLE_ADSENCE_CLIENT_ID)->firstOrFail();

        CacheServerHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }

    public function getGoogleAdsence(Request $request)
    {
        $type     = $request->input("type", GoogleAdsenceHelper::TYPE_SECTION);
        $position = $request->input("position", GoogleAdsenceHelper::POSITION_TOP);

        $typeCacheKey     = Str::lower($type);
        $positionCacheKey = Str::lower($position);

        $cacheKey = "site:google-adsence:type:{$typeCacheKey}:position:{$positionCacheKey}";

        $cacheTags = [
            'site',
            'site:google-adsence',
        ];

        $cachedData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cachedData !== null) {
            return $cachedData;
        }

        $data = GoogleAdsence::select([
            'name',
            'slug',
            "slot_id",
            "client_id",
            "type",
            "position",
        ])->where('type', $type)->where('position', $position)->get();

        CacheServerHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }

    public function getTopbarMenuTree(): array
    {
        $menuCode = MenuHelper::MENU_TYPE_TOPBAR;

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

        $menu = Menu::with(['menuType'])->select(["id", "name", 'slug'])->where('is_active', true)->whereRelation('menuType', 'name', $menuCode)->firstOrFail();

        $table = (new MenuItem())->getTable();

        $tree = MenuItem::withQueryConstraint(
            function (TreeQueryBuilder $query) use ($table, $menu) {
                $query->where("{$table}.menu_id", $menu->id);
            },
            function () {
                return MenuItem::tree()
                    ->select([
                        'id',
                        'url',
                        'name',
                        'model_id',
                        'model_type',
                        'slug_tree',
                        'name_tree',
                        'is_custom',
                        'position',
                    ])
                    ->orderBy('position')
                    ->orderBy('id')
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

        $menuCode = MenuHelper::MENU_TYPE_HEADER;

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

        $menu  = Menu::with(['menuType'])->select(["id", "name", 'slug'])->where('is_active', true)->whereRelation('menuType', 'name', $menuCode)->firstOrFail();
        $table = (new MenuItem())->getTable();

        $tree = MenuItem::withQueryConstraint(
            function (TreeQueryBuilder $query) use ($table, $menu) {
                $query->where("{$table}.menu_id", $menu->id);
            },
            function () {
                return MenuItem::tree()
                    ->select([
                        'id',
                        'url',
                        'name',
                        'model_id',
                        'model_type',
                        'slug_tree',
                        'name_tree',
                        'is_custom',
                        'position',
                    ])
                    ->orderBy('position')
                    ->orderBy('id')
                    ->get();
            }
        )->whereNull("parent_id")->toTree();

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

        $menuCode = MenuHelper::MENU_TYPE_HEADER;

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

        $menu  = Menu::with(['menuType'])->select(["id", "name", 'slug'])->where('is_active', true)->whereRelation('menuType', 'name', $menuCode)->firstOrFail();
        $table = (new MenuItem())->getTable();

        $tree = MenuItem::withQueryConstraint(
            function (TreeQueryBuilder $query) use ($table, $menu) {
                $query->where("{$table}.menu_id", $menu->id);
            },
            function () {
                return MenuItem::tree()
                    ->select([
                        'id',
                        'url',
                        'name',
                        'model_id',
                        'model_type',
                        'slug_tree',
                        'name_tree',
                        'is_custom',
                        'position',
                    ])
                    ->orderBy('position')
                    ->orderBy('id')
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
