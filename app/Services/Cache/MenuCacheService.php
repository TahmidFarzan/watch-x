<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Pagination\Paginator;

class MenuCacheService
{
    private int $cachedTTL = 300;
    private int $perPage           = 10;

    public function isConnected(): bool
    {
        return CacheHelper::canUseTags() && CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheHelper::clearCachedByTag(CacheHelper::MODEL_MENU);
    }

    private function getPerPage(int | null $perPage = null): int
    {
        return $perPage ?? $this->perPage;
    }

    private function dbMenuBySlug(string $slug): Menu
    {
        $record = Menu::with([
            'menuType',
            'menuItems',
        ]);

        $record = $record->where('slug', $slug)->firstOrFail();

        return $record;
    }

    private function dbMenuByMenuTypeCode(string $menuTypeCode): Menu
    {
        $record = Menu::with([
            'menuType',
            'menuItems',
        ]);
        $record = $record->whereRelation('menuType', 'name', $menuTypeCode)->firstOrFail();

        return $record;
    }

    private function dbMenuItems(Menu $menu, MenuItem | null $parentMenuItem = null, int | null $perPage = null)
    {
        $records = MenuItem::with([
            'model',
            'menu',
            'menu.menuType',
        ]);

        if ($parentMenuItem && $parentMenuItem?->id) {
            $records = $records->where("parent_id", $parentMenuItem?->id);
        } else {
            $records = $records->whereNull("parent_id");
        }

        if ($menu && $menu?->id) {
            $records = $records->where('menu_id', $menu->id);
        }

        $records = $records->orderBy('position', 'asc')
            ->orderBy('id', 'asc')
            ->paginate($this->getPerPage($perPage));

        return $records;
    }

    private function dbMenuItemBySlug(string $slug): MenuItem
    {
        $record = MenuItem::with([
            'model',
            'menu',
            'menu.menuType',
        ]);
        $record = $record->where('slug', $slug)->firstOrFail();

        return $record;
    }

    public function getMenuBySlug(string $key, string $slug, int | null $cachedTTL = null): Menu
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_MENU, 'by-slug', $slug);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_MENU, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE);

        $record = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $record) {
            $record = $this->dbMenuBySlug($slug);

            CacheHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }

    public function getMenuByMenuTypeCode(string $key, string $menuTypeCode, int | null $cachedTTL = null): Menu
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_MENU, 'by-menu-type-code', $menuTypeCode);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_MENU, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE);

        $record = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $record) {
            $record = $this->dbMenuByMenuTypeCode($menuTypeCode);

            CacheHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }

    public function getMenuItemBySlug(string $key, string $slug, int | null $cachedTTL = null): MenuItem
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_MENU_ITEM, 'by-slug', $slug);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU, CacheHelper::MODEL_MENU_TYPE, CacheHelper::MODEL_PAGE, CacheHelper::MODEL_UPLOAD_CATEGORY);

        $record = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $record) {
            $record = $this->dbMenuItemBySlug($slug);

            CacheHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }

    public function getMenuItems(string $key, Menu $menu, MenuItem | null $parentMenuItem = null, int | null $perPage = null, int | null $cachedTTL = null)
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_MENU_ITEM, 'index', $menu->getKey(), ['parent' => $parentMenuItem?->getKey(), 'per-page' => $perPage, 'page' => Paginator::resolveCurrentPage(), 'path' => Paginator::resolveCurrentPath()]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU, CacheHelper::MODEL_MENU_TYPE, CacheHelper::MODEL_PAGE, CacheHelper::MODEL_UPLOAD_CATEGORY);

        $records = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $records) {
            $records = $this->dbMenuItems($menu, $parentMenuItem, $perPage);

            CacheHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $records;
    }
}
