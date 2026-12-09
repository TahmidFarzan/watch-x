<?php

namespace App\Services;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Helpers\GoogleAdsenceHelper;
use App\Helpers\MenuHelper;
use App\Helpers\SettingHelper;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Setting;
use App\Services\Cache\GoogleAdsenceCacheService;
use App\Services\Cache\MenuCacheService;
use App\Services\Cache\SettingCacheService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class SiteService
{
    private int $cachedTTL = 300;
    private MenuCacheService $menuCacheService;
    private SettingCacheService $settingCacheService;
    private GoogleAdsenceCacheService $googleAdsenceCacheService;

    public function __construct(
        MenuCacheService $menuCacheService,
        SettingCacheService $settingCacheService,
        GoogleAdsenceCacheService $googleAdsenceCacheService
    ) {
        $this->menuCacheService          = $menuCacheService;
        $this->settingCacheService       = $settingCacheService;
        $this->googleAdsenceCacheService = $googleAdsenceCacheService;
    }

    public function menuItem(string $slug): MenuItem
    {
        return $this->menuCacheService->getMenuItemBySlug(CacheHelper::SCOPE_LAYOUT, $slug, $this->cachedTTL);
    }

    public function themes(): Collection
    {
        $themeSetting     = $this->settingCacheService->getThemeSetting(
            CacheHelper::SCOPE_LAYOUT,
            CacheServerHelper::sixHoursInSecond
        );
        $googleAdsSetting = $this->settingCacheService->getGoogleAdsSetting(
            CacheHelper::SCOPE_LAYOUT,
            CacheServerHelper::sixHoursInSecond
        );

        $items = [];

        foreach ($themeSetting->options ?? [] as $group) {
            $groupName = $group['name'] ?? null;

            if ($groupName === null) {
                continue;
            }

            foreach ($group['options'] ?? [] as $optionKey => $option) {
                $items[] = [
                    'key'   => $optionKey,
                    'label' => SettingHelper::optionLabel($optionKey),
                    'group' => SettingHelper::groupSiteLabel($groupName),
                    'value' => $option['value'] ?? null,
                ];
            }
        }

        foreach ($googleAdsSetting->options ?? [] as $optionKey => $option) {
            $items[] = [
                'key'   => $optionKey,
                'label' => SettingHelper::optionLabel($optionKey),
                'group' => SettingHelper::groupSiteLabel(SettingHelper::GROUP_GOOGLE_ADS),
                'value' => $option['value'] ?? null,
            ];
        }

        return new Collection($items);
    }

    public function googleAdsSetting(): Setting
    {
        return $this->settingCacheService->getGoogleAdsSetting(
            CacheHelper::SCOPE_LAYOUT,
            CacheServerHelper::sixHoursInSecond
        );
    }

    public function getGoogleAdsence(Request $request): Collection
    {
        $type     = $request->input("type", GoogleAdsenceHelper::TYPE_SECTION);
        $position = $request->input("position", GoogleAdsenceHelper::POSITION_TOP);

        return $this->googleAdsenceCacheService->getGoogleAdsencesByTypeAndPosition(
            CacheHelper::SCOPE_LAYOUT,
            $type,
            $position,
            $this->cachedTTL
        );
    }

    public function getTopbarMenuMenuItem(Request $request): array
    {
        $perPage  = 10;
        $page     = Paginator::resolveCurrentPage();
        $menuCode = MenuHelper::MENU_TYPE_TOPBAR;

        $cacheKey = CacheHelper::key(CacheHelper::SCOPE_LAYOUT, CacheHelper::MODEL_MENU_ITEM, 'topbar', $page);

        $cacheTags = $this->menuItemCacheTags();

        $cachedData = CacheHelper::getCachedData($cacheKey, $cacheTags);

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

        CacheHelper::cachedData(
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
        $page    = Paginator::resolveCurrentPage();

        $cacheKey = CacheHelper::key(CacheHelper::SCOPE_LAYOUT, CacheHelper::MODEL_MENU_ITEM, 'header', $page);

        $menuCode = MenuHelper::MENU_TYPE_HEADER;

        $cacheTags = $this->menuItemCacheTags();

        $cachedData = CacheHelper::getCachedData($cacheKey, $cacheTags);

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

        CacheHelper::cachedData(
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
        $page     = Paginator::resolveCurrentPage();

        $cacheKey = CacheHelper::key(CacheHelper::SCOPE_LAYOUT, CacheHelper::MODEL_MENU_ITEM, 'footer', $page);

        $cacheTags = $this->menuItemCacheTags();

        $cachedData = CacheHelper::getCachedData($cacheKey, $cacheTags);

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

        CacheHelper::cachedData(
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
        $page    = Paginator::resolveCurrentPage();

        $menu = $menuItem->menu;

        $cacheKey = CacheHelper::key(CacheHelper::SCOPE_LAYOUT, CacheHelper::MODEL_MENU_ITEM, 'children', $menuItem->getKey(), ['menu' => $menu->getKey(), 'page' => $page]);

        $cacheTags = $this->menuItemCacheTags();

        $cachedData = CacheHelper::getCachedData($cacheKey, $cacheTags);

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

        CacheHelper::cachedData(
            $cacheKey,
            $data,
            CacheServerHelper::sixHoursInSecond,
            $cacheTags
        );

        return $data;
    }

    private function menuItemCacheTags(): array
    {
        return CacheHelper::scopeEntityTags(
            CacheHelper::SCOPE_LAYOUT,
            CacheHelper::MODEL_MENU_ITEM,
            CacheHelper::MODEL_MENU,
            CacheHelper::MODEL_MENU_TYPE,
            CacheHelper::MODEL_PAGE,
            CacheHelper::MODEL_UPLOAD_CATEGORY
        );
    }
}
