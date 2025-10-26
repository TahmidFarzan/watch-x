<?php
namespace App\Services;

use App\Contracts\Service\SearchServiceContract;
use App\Helpers\MediaHelper;
use App\Helpers\SystemHelper;
use App\Models\Media;
use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SearchService implements SearchServiceContract
{
    // System static
    public function genders(Request $request): array
    {
        $records = SystemHelper::genders();

        if ($request->filled('search')) {
            $search  = strtolower($request->input('search'));
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function perPages(Request $request): array
    {
        $records = SystemHelper::perPages();

        if ($request->filled('search')) {
            $search  = strtolower($request->input('search'));
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function religions(Request $request): array
    {
        $religions = SystemHelper::religions();

        if ($request->filled('search')) {
            $search    = $request->input('search');
            $religions = $religions->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $religionItems = $religions->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $religionItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function maritalStatuses(Request $request): array
    {
        $records = SystemHelper::maritalStatuses();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function activityLogEvents(Request $request): array
    {
        $records = SystemHelper::activityLogEvents();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function activityLogSubjectTypes(Request $request): array
    {
        $records = SystemHelper::activityLogSubjectTypes();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function mediaRoles(Request $request): array
    {
        $records = MediaHelper::mediaRoles();

        if ($request->filled('search')) {
            $search  = strtolower($request->input('search'));
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function appEnvironments(Request $request): array
    {
        $records = SystemHelper::appEnvironments();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function sessionDrivers(Request $request): array
    {
        $records = SystemHelper::sessionDrivers();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function mailMailers(Request $request): array
    {
        $records = SystemHelper::mailMailers();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function mailEncryptions(Request $request): array
    {
        $records = SystemHelper::mailEncryptions();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function dateTimeDateFormats(Request $request): array
    {
        $records = SystemHelper::dateTimeDateFormats();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function dateTimeTimeFormats(Request $request): array
    {
        $records = SystemHelper::dateTimeTimeFormats();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function mediaMediaLibraryMediaDisks(Request $request): array
    {
        $records = SystemHelper::mediaMediaLibraryMediaDisks();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function logViewerDatetimeFormats(Request $request): array
    {
        $records = SystemHelper::logViewerDatetimeFormats();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    // Non System model
    public function users(Request $request): array
    {
        $records = User::query()
            ->where('is_administrator', true)
            ->whereNull('deleted_at');

        if ($request->filled('search')) {
            $records->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->input('search') . '%')
                    ->orWhere('email', 'like', '%' . $request->input('search') . '%');
            });
        }

        $records = $records->orderBy('id', 'desc')->paginate($request->input('per_page', 25));

        $recordItems = $records->map(fn($record) => [
            'id'   => $record->id,
            'name' => $record->name,
            'slug' => $record->slug,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
        ];
    }

    public function medias(Request $request): array
    {
        $records = Media::query();

        if ($request->filled('search')) {
            $records->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->input('search') . '%')
                    ->orWhere('custom_properties->alt', 'like', '%' . $request->input('search') . '%')
                    ->orWhere('custom_properties->caption', 'like', '%' . $request->input('search') . '%');
            });
        }

        if ($request->filled('media_type')) {
            $records->where('mime_type', 'like', $request->input('media_type') . '%');
        }

        $records = $records->orderBy('id', 'desc')->paginate($request->get('per_page', 25));

        $recordItems = $records->map(fn($record) => [
            'id'              => $record->id,
            'name'            => $record->name,
            'slug'            => $record->slug,
            'caption'         => $record->getCustomProperty('caption'),
            'alt'             => $record->getCustomProperty('alt'),
            'media_type'      => $record->getTypeFromMime(),
            'media_mime_type' => $record->mime_type,
            'url'             => $record->getUrl(),
        ]);

        return [
            'items'        => $recordItems,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
        ];
    }

    public function mediaModels(Request $request): array
    {
        $recordItems = Media::distinct()->pluck('model_type')->map(fn($type) => [
            'name' => class_basename($type),
            'id'   => $type,
        ])->toArray();

        return [
            'items'        => $recordItems,
            'total'        => count($recordItems),
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function uploadCategories(Request $request): array
    {
        $records = UploadCategory::query();

        if ($request->filled("search")) {
            $records = $records->where('name', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->filled("only_main") && ($request->input('only_main') == true) && ! $request->filled("parent_id")) {
            $records = $records->whereNull('parent_id');
        }

        if ($request->filled("parent_id")) {
            $records = $records->where('parent_id', $request->input('parent_id'));
        }

        $records     = $records->where("is_active", true)->orderBy("id", "desc");
        $records     = $records->paginate($request->input('per_page', 10));
        $recordItems = $records->map(function ($item) {
            return [
                'id'              => $item->id,
                'name'            => $item->name,
                'slug'            => $item->slug,
                'parent'          => $item->parent,
                'has_descendants' => $item->has_descendants,
            ];
        });
        return [
            'items'        => $recordItems,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
        ];
    }

    public function uploads(Request $request): array
    {
        $records = Upload::query();

        if ($request->filled("search")) {
            $records = $records->where('name', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->filled("upload_category_id")) {
            $uploadCategoryTreeByIds = self::uploadCategoryTreeById($request->input('upload_category_id'));
            $records                 = $records->whereIn('upload_category_id', $uploadCategoryTreeByIds);
        }

        $records     = $records->where("is_active", true)->orderBy("id", "desc");
        $records     = $records->paginate($request->input('per_page', 10));
        $recordItems = $records->map(function ($item) {
            return [
                'id'   => $item->id,
                'name' => $item->name,
                'slug' => $item->slug,
            ];
        });
        return [
            'items'        => $recordItems,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
        ];
    }

    public function mediaCollections(Request $request): array
    {
        $recordItems = Media::distinct()->pluck('collection_name')->map(fn($name) => [
            'name' => $name,
            'id'   => $name,
        ])->toArray();

        return [
            'items'        => $recordItems,
            'total'        => count($recordItems),
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function uploadTypes(Request $request): array
    {
        $records = SystemHelper::uploadTypes();

        if ($request->filled('search')) {
            $search  = $request->input('search');
            $records = $records->filter(
                fn($row) =>
                stripos($row->id, $search) !== false || stripos($row->name, $search) !== false
            );
        }

        $recordItems = $records->map(fn($row) => [
            'id'   => $row->id,
            'name' => $row->name,
        ]);

        return [
            'items'        => $recordItems,
            'total'        => 1,
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function uploadCategoryTree(Request $request): array
    {
        $records = UploadCategory::whereNull('parent_id')->where("is_active", true);

        if ($request->filled("search")) {
            $records = $records->where('name', 'like', '%' . $request->input('search') . '%');
        }
        $records = $records->orderBy("id", "asc");
        $records = $records->with(['children' => function ($records) {
            $records->where("is_active", true);
        }])->orderBy('id', 'desc')
            ->paginate($request->input('per_page', 2));

        $recordItems = self::formatCategoryTree($records->getCollection());

        return [
            'items'        => $recordItems,
            // 'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
            'per_page'     => $records->perPage(),
        ];
    }

    // Auth
    public function user($slugOrId): User
    {
        return User::where("id", $slugOrId)->orWhere("slug", $slugOrId)->firstOrFail();
    }

    public function uploadCategory($slugOrId): UploadCategory
    {
        return UploadCategory::where("id", $slugOrId)->orWhere("slug", $slugOrId)->firstOrFail();
    }

    public function mediaModel($model, $slugOrId)
    {
        $model = str_replace('\\\\', '\\', $model);

        if (! class_exists($model) || ! is_subclass_of($model, Model::class)) {
            abort(400, 'Invalid model class.');
        }

        return $model::where('id', $slugOrId)->orWhere('slug', $slugOrId)->firstOrFail();
    }

    // Private
    private static function formatCategoryTree($records, $level = 0)
    {
        $recordItems = [];
        foreach ($records as $record) {
            $indentation   = str_repeat('-- ', $level);
            $recordItems[] = [
                'id'   => $record->id,
                'name' => $record->name,
                'indentation_name' => $record->indentation_name,
            ];

            if ($record->children->isNotEmpty()) {
                $recordItems = array_merge($recordItems, self::formatCategoryTree($record->children, $level + 1));
            }
        }
        return $recordItems;
    }

    private static function uploadCategoryTreeById($id): array
    {
        $uploadCategory = UploadCategory::where('id', $id)->firstOrFail();
        return $uploadCategory->bloodline()->pluck('id')->toArray();
    }
}
