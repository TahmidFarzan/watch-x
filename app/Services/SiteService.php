<?php

namespace App\Services;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Helpers\GoogleAdsenceHelper;
use App\Helpers\MenuHelper;
use App\Helpers\ThemeHelper;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Theme;
use App\Services\Cache\GoogleAdsenceCacheService;
use App\Services\Cache\MenuCacheService;
use App\Services\Cache\ThemeCacheService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class SiteService
{
    private int $cachedTTL = 300;
    private MenuCacheService $menuCacheService;
    private ThemeCacheService $themeCacheService;
    private GoogleAdsenceCacheService $googleAdsenceCacheService;

    public function __construct(
        MenuCacheService $menuCacheService,
        ThemeCacheService $themeCacheService,
        GoogleAdsenceCacheService $googleAdsenceCacheService
    ) {
        $this->menuCacheService          = $menuCacheService;
        $this->themeCacheService         = $themeCacheService;
        $this->googleAdsenceCacheService = $googleAdsenceCacheService;
    }

    public function menuItem(string $slug): MenuItem
    {
        return $this->menuCacheService->getMenuItemBySlug(CacheHelper::KEY_LAYOUT, $slug, $this->cachedTTL);
    }

    public function themes(): Collection
    {
        return $this->themeCacheService->getThemes(
            CacheHelper::KEY_LAYOUT,
            CacheServerHelper::sixHoursInSecond
        );
    }

    public function themeHeader(): Collection
    {
        $labels = [
            ThemeHelper::OPTION_GOOGLE_SEARCH_CONSOLE_HEADER,
            ThemeHelper::OPTION_GOOGLE_ANALYTIC_HEADER,
            ThemeHelper::OPTION_GOOGLE_TAG_MANAGER_HEADER,
        ];

        return $this->themeCacheService->getThemesByGroupAndLabels(
            CacheHelper::KEY_LAYOUT,
            ThemeHelper::GROUP_APP,
            $labels,
            CacheServerHelper::sixHoursInSecond
        );
    }

    public function themeBody(): Collection
    {
        $labels = [
            ThemeHelper::OPTION_GOOGLE_TAG_MANAGER_BODY,
        ];

        return $this->themeCacheService->getThemesByGroupAndLabels(
            CacheHelper::KEY_LAYOUT,
            ThemeHelper::GROUP_APP,
            $labels,
            CacheServerHelper::sixHoursInSecond
        );
    }

    public function themeGoogleAdCLientId(): Theme
    {
        return $this->themeCacheService->getThemeByGroupAndLabel(
            CacheHelper::KEY_LAYOUT,
            ThemeHelper::GROUP_APP,
            ThemeHelper::OPTION_GOOGLE_ADSENCE_CLIENT_ID,
            CacheServerHelper::sixHoursInSecond
        );
    }

    public function getGoogleAdsence(Request $request): Collection
    {
        $type     = $request->input("type", GoogleAdsenceHelper::TYPE_SECTION);
        $position = $request->input("position", GoogleAdsenceHelper::POSITION_TOP);

        return $this->googleAdsenceCacheService->getGoogleAdsencesByTypeAndPosition(
            CacheHelper::KEY_LAYOUT,
            $type,
            $position,
            $this->cachedTTL
        );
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
