<?php
namespace App\Services;

use App\Models\MenuItem;
use App\Models\Theme;
use Illuminate\Http\Request;
use Staudenmeir\LaravelAdjacencyList\Eloquent\Builder as TreeQueryBuilder;

class SiteService
{
    public function getActiveTheme(): Theme
    {
        return Theme::where('is_active', true)->firstOrFail();
    }

    public function loadThemeRelations(Theme $theme): Theme
    {
        $theme->load([
            'createdBy',
            'topbarMenu',
            'headerMenu',
            'footerMenu',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);
        $theme->updated_by = $theme->updatedBy() ?? null;
        return $theme;
    }

    public function getNavMenuItems(Request $request): array
    {
        $query = MenuItem::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->filled('menu_id')) {
            $query->where('menu_id', $request->input('menu_id'));
        }

        $records = $query->orderBy('position', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $items = $records->map(fn($item) => [
            'id' => $item->id,
            'name' => $item->name,
            'menu' => $item->menu,
            'parent' => $item->parent,
            'menu_url' => $item->menu_url,
            'is_only_guest' => $item->is_only_guest,
            'is_only_auth' => $item->is_only_auth,
        ]);

        return [
            'items' => $items,
            'total' => $records->count(),
            'current_page' => 1,
            'last_page' => 1,
        ];
    }

    public function getNavMenuTree(Request $request): array
    {
        $menuId = $request->input('menu_id');
        $table = (new MenuItem())->getTable();

        $tree = MenuItem::withQueryConstraint(
            function (TreeQueryBuilder $query) use ($table, $menuId) {
                if ($menuId) {
                    $query->where("{$table}.menu_id", $menuId);
                }
            },
            function () {
                return MenuItem::tree()
                    ->orderBy('position', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();
            }
        )->toTree();

        return [
            'items' => $tree,
            'total' => $tree->count(),
            'current_page' => 1,
            'last_page' => 1,
        ];
    }
}
