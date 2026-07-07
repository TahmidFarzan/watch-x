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

class SiteService
{
    public function menuItem(string $slug): MenuItem
    {
        $cacheKey = "site:menu:menu-item:{$slug}";

        $cacheTags = [
            "site",
            'site:menu',
            'site:menu:menu-item',
            $cacheKey,
        ];

        $cachedData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cachedData !== null) {
            return $cachedData;
        }

        $data = MenuItem::select([
            'id',
            'name',
            'slug',
            'url',
            'language_id',
            'model_type',
            'model_id',
            'menu_id',
        ])
            ->with([
                'model:id,slug',
                'language:id,name,code,locale,slug',
                'menu:id,name,language_id,slug,menu_type_id',
                'menu.menuType:id,name,slug',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        CacheServerHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }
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

    public function getTopbarMenuMenuItem(Request $request): array
    {
        $perPage  = 10;
        $page     = max((int) $request->input('page', 1), 1);
        $menuCode = MenuHelper::MENU_TYPE_TOPBAR;

        $cacheKey = "site:theme:topbar-menus:menu-items:page:{$page}";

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

        $query = MenuItem::select([
            'id',
            'name',
            "slug",
            'url',
            "model_type",
            "model_id",
            'position',
            "depth",
            "level",
            "parent_id",
        ])
            ->with([
                'model',
                "children:id,name,slug,url,model_type,model_id,position,parent_id",
                "children.model",
            ])
            ->whereNull("parent_id")
            ->where('menu_id', $menu->id)
            ->whereRelation('menu.menuType', 'name', $menuCode)
            ->orderBy('position', 'asc')
            ->orderBy('id', 'asc')
            ->paginate($perPage);

        $list = $query->map(fn($row) => [
            'id'              => $row->id,
            'name'            => $row->name,
            'slug'            => $row->slug,
            'parent'          => $row->parent,
            'has_descendants' => $row->has_descendants,
            'public_url'      => $row->public_url ?? null,
            "children"        => $row?->children ?? null,
        ]);

        $data = [
            'items'        => $list,
            'total'        => $query->total(),
            'current_page' => $query->currentPage(),
            'last_page'    => $query->lastPage(),
            'per_page'     => $query->perPage(),
        ];

        CacheServerHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }

    public function getHeaderMenuMenuItem(Request $request): array
    {
        $perPage = 10;
        $page    = max((int) $request->input('page', 1), 1);

        $cacheKey = "site:theme:header-menus:menu-items:page:{$page}";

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

        $menu = Menu::with(['menuType'])
            ->select(["id", "name", 'slug'])
            ->whereRelation('menuType', 'name', $menuCode)->where('is_active', true)->firstOrFail();

        $query = MenuItem::select([
            'id',
            'name',
            "slug",
            'url',
            "model_type",
            "model_id",
            'position',
            "depth",
            "level",
            "parent_id",
        ])
            ->with([
                'model',
                "children:id,name,slug,url,model_type,model_id,position,parent_id",
                "children.model",
            ])
            ->whereNull("parent_id")
            ->where('menu_id', $menu->id)
            ->whereRelation('menu.menuType', 'name', $menuCode)
            ->orderBy('position', 'asc')
            ->orderBy('id', 'asc')
            ->paginate($perPage);

        $list = $query->map(fn($row) => [
            'id'              => $row->id,
            'name'            => $row->name,
            'slug'            => $row->slug,
            'parent'          => $row->parent,
            'has_descendants' => $row->has_descendants,
            'public_url'      => $row->public_url ?? null,
            "children"        => $row?->children ?? null,
        ]);

        $data = [
            'items'        => $list,
            'total'        => $query->total(),
            'current_page' => $query->currentPage(),
            'last_page'    => $query->lastPage(),
            'per_page'     => $query->perPage(),
        ];

        CacheServerHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }

    public function getFooterMenuMenuItem(Request $request): array
    {
        $perPage  = 20;
        $menuCode = MenuHelper::MENU_TYPE_FOOTER;
        $page     = max((int) $request->input('page', 1), 1);

        $cacheKey = "site:theme:footer-menus:menu-items:page:{$page}";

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

        $menu = Menu::with(['menuType'])->select(["id", "name", 'slug'])->where('is_active', true)->whereRelation('menuType', 'name', $menuCode)->firstOrFail();

        $query = MenuItem::select([
            'id',
            'name',
            "slug",
            'url',
            "model_type",
            "model_id",
            'position',
            "depth",
            "level",
            "parent_id",
        ])
            ->with([
                'model',
                "children:id,name,slug,url,model_type,model_id,position,parent_id",
                "children.model",
            ])
            ->whereNull("parent_id")
            ->where('menu_id', $menu->id)
            ->whereRelation('menu.menuType', 'name', $menuCode)
            ->orderBy('position', 'asc')
            ->orderBy('id', 'asc')
            ->paginate($perPage);

        $list = $query->map(fn($row) => [
            'id'              => $row->id,
            'name'            => $row->name,
            'slug'            => $row->slug,
            'parent'          => $row->parent,
            'has_descendants' => $row->has_descendants,
            'public_url'      => $row->public_url,
            "children"        => $row->children,
        ]);

        $data = [
            'items'        => $list,
            'total'        => $query->total(),
            'current_page' => $query->currentPage(),
            'last_page'    => $query->lastPage(),
            'per_page'     => $query->perPage(),
        ];

        CacheServerHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }

    public function menuItemSubMenuItems(Request $request, MenuItem $menuItem): array
    {
        $perPage = 10;
        $page    = max((int) $request->input('page', 1), 1);

        $menu     = $menuItem->menu;
        $menuType = $menu->menuType;

        $cacheKey = "site:menu-type:{$menuType->slug}:menu:{$menu->slug}:menu-item:{$menuItem->slug}:menu-items:per-page:{$perPage}:page:{$page}";

        $cacheTags = [
            'site',
            "site:language",
            "site:language:menu-type:{$menuType->slug}",
            "site:language:menu-type:{$menuType->slug}:menu:{$menu->slug}",
            "site:language:menu-type:{$menuType->slug}:menu:{$menu->slug}:menu-item:{$menuItem->slug}",
            "site:language:menu-type:{$menuType->slug}:menu:{$menu->slug}:menu-item:{$menuItem->slug}:menu-items",
        ];

        $cachedData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cachedData !== null) {
            return $cachedData;
        }

        $records = MenuItem::query()
            ->with([
                'model',
            ])
            ->select([
                'id',
                'name',
                "slug",
                "model_type",
                "model_id",
                'position',
            ])
            ->where('parent_id', $menuItem->id)
            ->orderBy('position', 'asc')
            ->orderBy('id', 'asc')
            ->paginate($perPage);

        $list = $records->getCollection()->map(fn($row) => [
            'id'              => $row->id,
            'name'            => $row->name,
            'slug'            => $row->slug,
            'parent'          => $row->parent,
            'has_descendants' => $row->has_descendants,
            'public_url'      => $row->public_url,
        ]);

        $data = [
            'items'        => $list,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
            'per_page'     => $records->perPage(),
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
