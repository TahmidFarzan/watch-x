<?php
namespace App\Services;

use App\Helpers\ActivityLogHelper;
use App\Helpers\DatatableHelper;
use App\Helpers\GoogleAdsenceHelper;
use App\Helpers\MenuHelper;
use App\Helpers\UserHelper;
use App\Models\MenuItem;
use App\Models\MenuType;
use App\Models\Page;
use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadDownloadResolution;
use App\Models\UploadTag;
use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class SearchService
{
    public function genders(Request $request): array
    {
        $options = UserHelper::genders();

        if ($request->filled('search')) {
            $search  = strtolower($request->input('search'));
            $options = $options->filter(
                fn($row) =>
                stripos((string) $row->id, $search) !== false ||
                stripos($row->name, $search) !== false
            );
        }

        $items = $options->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $items,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function perPages(Request $request): array
    {
        $options = DatatableHelper::perPages();

        if ($request->filled('search')) {
            $search  = strtolower($request->input('search'));
            $options = $options->filter(
                fn($row) =>
                stripos((string) $row->id, $search) !== false ||
                stripos($row->name, $search) !== false
            );
        }

        $items = $options->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $items,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function religions(Request $request): array
    {
        $options = UserHelper::religions();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $options = $options->filter(
                fn($row) =>
                stripos((string) $row->id, $search) !== false ||
                stripos($row->name, $search) !== false
            );
        }

        $items = $options->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $items,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function maritalStatuses(Request $request): array
    {
        $options = UserHelper::maritalStatuses();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $options = $options->filter(
                fn($row) =>
                stripos((string) $row->id, $search) !== false ||
                stripos($row->name, $search) !== false
            );
        }

        $items = $options->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $items,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function activityLogEvents(Request $request): array
    {
        $options = ActivityLogHelper::activityLogEvents();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $options = $options->filter(
                fn($row) =>
                stripos((string) $row->id, $search) !== false ||
                stripos($row->name, $search) !== false
            );
        }

        $items = $options->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $items,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function activityLogSubjectTypes(Request $request): array
    {
        $options = ActivityLogHelper::activityLogSubjectTypes();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $options = $options->filter(
                fn($row) =>
                stripos((string) $row->id, $search) !== false ||
                stripos($row->name, $search) !== false
            );
        }

        $items = $options->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $items,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function menuItemModels(Request $request): array
    {
        $items = MenuHelper::menuItemModels();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $items  = $items->filter(fn($row) =>
                stripos($row->id, $search) !== false ||
                stripos($row->name, $search) !== false
            );
        }

        $list = $items->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $list,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function googleAdsenceTypes(Request $request): array
    {
        $options = GoogleAdsenceHelper::types();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $options = $options->filter(
                fn($row) =>
                stripos((string) $row->id, $search) !== false ||
                stripos($row->name, $search) !== false
            );
        }

        $items = $options->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $items,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function googleAdsencePositions(Request $request): array
    {
        $options = GoogleAdsenceHelper::positions();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $options = $options->filter(
                fn($row) =>
                stripos((string) $row->id, $search) !== false ||
                stripos($row->name, $search) !== false
            );
        }

        $items = $options->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $items,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function menuTypes(Request $request): array
    {
        $query = MenuType::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('except_id')) {
            $query->whereNot("id", $request->input('except_id'));
        }

        $records = $query
            ->orderByDesc('id')
            ->paginate($request->input('per_page', 25));

        $items = $records->map(fn($user) => [
            'id'     => $user->id,
            'name'   => $user->name,
        ]);

        return [
            'items'        => $items,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
        ];
    }

    public function userPermissions(Request $request): array
    {
        $query = UserPermission::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('module', 'like', "%{$search}%")
                    ->orWhere('access', 'like', "%{$search}%");
            });
        }

        if ($request->filled('except_id')) {
            $query->whereNot("id", $request->input('except_id'));
        }

        $records = $query
            ->orderByDesc('id')
            ->paginate($request->input('per_page', 25));

        $items = $records->map(fn($user) => [
            'id'     => $user->id,
            'module' => $user->module,
            'access' => $user->access,
            'name'   => $user->name,
        ]);

        return [
            'items'        => $items,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
        ];
    }

    public function userPermissionsByGroup(Request $request): array
    {
        $query = UserPermission::query();

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('module', 'like', "%{$search}%")
                    ->orWhere('access', 'like', "%{$search}%");
            });
        }

        if ($request->filled('except_id')) {
            $query->whereKeyNot($request->input('except_id'));
        }

        return $query
            ->orderBy('module')
            ->orderBy('access')
            ->get()
            ->groupBy('module')
            ->toArray();
    }

    public function users(Request $request): array
    {
        $query = User::query()
            ->whereNull('deleted_at');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $records = $query
            ->orderByDesc('id')
            ->paginate($request->input('per_page', 25));

        $items = $records->map(fn($user) => [
            'id'   => $user->id,
            'name' => $user->name,
            'slug' => $user->slug,
        ]);

        return [
            'items'        => $items,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
        ];
    }

    public function uploadCategories(Request $request): array
    {
        $query = UploadCategory::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('only_main') && $request->boolean('only_main') && ! $request->filled('parent_id')) {
            $query->whereNull('parent_id');
        }

        if ($request->filled('parent_id')) {
            $query->where('parent_id', $request->input('parent_id'));
        }

        $query->where('is_active', true)->orderByDesc('id');

        $records = $query->paginate($request->input('per_page', 10));

        $items = $records->map(fn($category) => [
            'id'              => $category->id,
            'name'            => $category->name,
            'slug'            => $category->slug,
            'parent'          => $category->parent,
            'has_descendants' => $category->has_descendants,
        ]);

        return [
            'items'        => $items,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
        ];
    }

    public function uploadTags(Request $request): array
    {
        $query = UploadTag::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%");
        }

        $query->where('is_active', true)->orderByDesc('id');

        $records = $query->paginate($request->input('per_page', 10));

        $items = $records->map(fn($tag) => [
            'id'   => $tag->id,
            'name' => $tag->name,
            'slug' => $tag->slug,
        ]);

        return [
            'items'        => $items,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
        ];
    }

    public function uploadDownloadResolutions(Request $request): array
    {
        $query = UploadDownloadResolution::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%");
        }

        $records = $query->paginate($request->input('per_page', 10));

        $items = $records->map(fn($tag) => [
            'id'   => $tag->id,
            'name' => $tag->name,
            'slug' => $tag->slug,
        ]);

        return [
            'items'        => $items,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
        ];
    }

    public function uploads(Request $request): array
    {
        $query = Upload::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('upload_category_id')) {
            $categoryIds = self::uploadCategoryTreeById($request->input('upload_category_id'));
            $query->whereIn('upload_category_id', $categoryIds);
        }

        if ($request->filled('is_trending')) {
            $query->where('is_trending', $request->boolean('is_trending'));
        }

        if ($request->filled('is_populer') && $request->boolean('is_populer')) {
            $query->popular();
        }

        if ($request->filled('is_latest_release') && $request->boolean('is_latest_release')) {
            $query->latestRelease();
        }

        if ($request->filled('is_latest_added') && $request->boolean('is_latest_added')) {
            $query->latestAdded();
        }

        $query->where('is_active', true)->orderByDesc('id');

        $records = $query->paginate($request->input('per_page', 10));

        $items = $records->map(fn($upload) => [
            'id'   => $upload->id,
            'name' => $upload->name,
            'slug' => $upload->slug,
        ]);

        return [
            'items'        => $items,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
        ];
    }

    public function uploadCategoryTree(Request $request): array
    {
        $query = UploadCategory::whereNull('parent_id')
            ->where('is_active', true);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%");
        }

        $query->orderBy('id', 'asc');

        $paginator = $query
            ->with(['children' => function ($childrenQuery) {
                $childrenQuery->where('is_active', true);
            }])
            ->orderByDesc('id')
            ->paginate($request->input('per_page', 10));

        $items = self::formatCategoryTree($paginator->getCollection());

        return [
            'items'        => $items,
            'current_page' => $paginator->currentPage(),
            'last_page'    => $paginator->lastPage(),
            'per_page'     => $paginator->perPage(),
        ];
    }

    public function user(int | string $slugOrId): User
    {
        return User::with('userPermission')->where('id', $slugOrId)
            ->orWhere('slug', $slugOrId)
            ->firstOrFail();
    }

    public function uploadCategory(int | string $slugOrId): UploadCategory
    {
        return UploadCategory::where('id', $slugOrId)
            ->orWhere('slug', $slugOrId)
            ->firstOrFail();
    }

    public function uploadDownloadResolution(int | string $slugOrId): UploadDownloadResolution
    {
        return UploadDownloadResolution::where('id', $slugOrId)
            ->orWhere('slug', $slugOrId)
            ->firstOrFail();
    }

    public function userPermission(int | string $slugOrId): UserPermission
    {
        return UserPermission::where('id', $slugOrId)->orWhereSlug('slug', $slugOrId)->firstOrFail();
    }

    public function menuType(int | string $slugOrId): MenuType
    {
        return MenuType::where('id', $slugOrId)->orWhereSlug('slug', $slugOrId)->firstOrFail();
    }

    public function menuItemTree(Request $request): array
    {
        $query = MenuItem::whereNull('parent_id');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->filled('menu_id')) {
            $query->where('menu_id', $request->input('menu_id'));
        }

        $records = $query->orderBy('id', 'asc')
            ->with(['children'])
            ->orderBy('id', 'desc')
            ->paginate($request->input('per_page', 25));

        $list = self::formatMenuItemTree($records->getCollection());

        return [
            'items'        => $list,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
            'per_page'     => $records->perPage(),
        ];
    }

    public function pageTree(Request $request): array
    {
        $query = Page::whereNull('parent_id');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->filled('menu_id')) {
            $query->where('menu_id', $request->input('menu_id'));
        }

        $records = $query->orderBy('id', 'asc')
            ->with(['children'])
            ->orderBy('id', 'desc')
            ->paginate($request->input('per_page', 25));

        $list = self::formatPageTree($records->getCollection());

        return [
            'items'        => $list,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
            'per_page'     => $records->perPage(),
        ];
    }

    private static function formatCategoryTree(Collection $records, int $level = 0): array
    {
        $items = [];

        foreach ($records as $record) {
            $items[] = [
                'id'               => $record->id,
                'name'             => $record->name,
                'indentation_name' => $record->indentation_name,
            ];

            if ($record->children->isNotEmpty()) {
                $items = array_merge(
                    $items,
                    self::formatCategoryTree($record->children, $level + 1)
                );
            }
        }

        return $items;
    }

    private static function uploadCategoryTreeById(int $id): array
    {
        $category = UploadCategory::where('id', $id)->firstOrFail();

        return $category->bloodline()
            ->pluck('id')
            ->toArray();
    }

    private static function formatMenuItemTree($records, $level = 0)
    {
        $list = [];

        foreach ($records as $record) {
            $list[] = [
                'id'               => $record->id,
                'name'             => $record->name,
                'name_tree'        => $record->name_tree,
                'indentation_name' => $record->indentation_name,
            ];

            if ($record->children->isNotEmpty()) {
                $list = array_merge(
                    $list,
                    self::formatMenuItemTree($record->children, $level + 1)
                );
            }
        }

        return $list;
    }

    private static function formatPageTree($records, $level = 0)
    {
        $list = [];

        foreach ($records as $record) {
            $list[] = [
                'id'                => $record->id,
                'title'             => $record->title,
                'title_tree'        => $record->title_tree,
                'indentation_title' => $record->indentation_title,
            ];

            if ($record->children->isNotEmpty()) {
                $list = array_merge(
                    $list,
                    self::formatPageTree($record->children, $level + 1)
                );
            }
        }

        return $list;
    }

}
