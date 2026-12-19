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
        $themeSetting = $this->settingCacheService->getThemeSetting(
            CacheHelper::SCOPE_LAYOUT,
            CacheServerHelper::sixHoursInSecond
        );

        $items = [];
        $options = $themeSetting?->options ?? [];

        $isGrouped = is_array($options) && collect($options)->contains(fn ($value) => is_array($value) && ! array_key_exists('value', $value) && ! array_key_exists('key', $value));

        if ($isGrouped) {
            foreach ($options as $groupName => $groupOptions) {
                if (! is_array($groupOptions)) {
                    continue;
                }

                foreach ($groupOptions as $optionKey => $value) {
                    $items[] = [
                        'key'         => $optionKey,
                        'label'       => $this->formatLabel($optionKey),
                        'group'       => $this->formatLabel((string) $groupName),
                        'group_key'   => (string) $groupName,
                        'group_label' => $this->formatLabel((string) $groupName),
                        'value'       => $value,
                    ];
                }
            }
        } else {
            foreach ((array) $options as $group) {
                $groupName = is_array($group) ? (string) ($group['name'] ?? '') : '';
                $groupOptions = is_array($group) ? ($group['options'] ?? []) : [];

                if (! is_array($groupOptions)) {
                    continue;
                }

                foreach ($groupOptions as $option) {
                    if (! is_array($option)) {
                        continue;
                    }

                    $optionKey = (string) ($option['key'] ?? ($option['name'] ?? ''));
                    if ($optionKey === '') {
                        continue;
                    }

                    $items[] = [
                        'key'         => $optionKey,
                        'label'       => (string) ($option['label'] ?? $this->formatLabel($optionKey)),
                        'group'       => $this->formatLabel($groupName),
                        'group_key'   => $groupName,
                        'group_label' => $this->formatLabel($groupName),
                        'value'       => $option['value'] ?? null,
                    ];
                }
            }
        }

        return new Collection($items);
    }

    public function googleSEOSetting(): ?Setting
    {
        return $this->settingCacheService->getGoogleSEOSetting(
            CacheHelper::SCOPE_LAYOUT,
            CacheServerHelper::sixHoursInSecond
        );
    }

    public function googleAdSetting(): ?Setting
    {
        return $this->settingCacheService->getGoogleAdSetting(
            CacheHelper::SCOPE_LAYOUT,
            CacheServerHelper::sixHoursInSecond
        );
    }

    public function themeGoogleAdSetting(): array
    {
        $setting = $this->googleAdSetting();
        $options = $setting?->options ?? [];

        if (is_array($options) && ! empty($options)) {
            return [
                SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE => data_get($options, SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE, false),
                SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID => data_get($options, SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID, config('util.google-ad.test_client_id')),
            ];
        }

        $themeSetting = $this->settingCacheService->getThemeSetting(CacheHelper::SCOPE_LAYOUT, CacheServerHelper::sixHoursInSecond);
        $legacyGroup = data_get($themeSetting?->options, 'google-ad');
        if (is_array($legacyGroup) && ! empty($legacyGroup)) {
            return [
                SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE => data_get($legacyGroup, 'google_ad_enable', false),
                SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID => data_get($legacyGroup, 'google_adsence_client_id', config('util.google-ad.test_client_id')),
            ];
        }

        $legacy = $this->settingCacheService->getSettingByName(CacheHelper::SCOPE_LAYOUT, 'Google Ads Setting', CacheServerHelper::sixHoursInSecond);
        $legacyOptions = $legacy?->options ?? [];
        if (is_array($legacyOptions) && array_key_exists('google-adsence-client-id', $legacyOptions)) {
            $value = $legacyOptions['google-adsence-client-id']['value'] ?? $legacyOptions['google-adsence-client-id'] ?? null;
            $enabled = $legacyOptions['show-google-ad']['value'] ?? $legacyOptions['show-google-ad'] ?? false;
            return [
                SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE => $enabled,
                SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID => $value,
            ];
        }

        return [];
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

    private function formatLabel(string $value): string
    {
        return ucwords(str_replace(['-', '_'], ' ', $value));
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
