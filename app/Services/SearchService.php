<?php

namespace App\Services;

use App\Helpers\MediaHelper;
use App\Helpers\SystemHelper;
use App\Models\Media;
use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class SearchService
{
    public function genders(Request $request): array
    {
        $options = SystemHelper::genders();

        if ($request->filled('search')) {
            $search = strtolower($request->input('search'));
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
        $options = SystemHelper::perPages();

        if ($request->filled('search')) {
            $search = strtolower($request->input('search'));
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
        $options = SystemHelper::religions();

        if ($request->filled('search')) {
            $search = $request->input('search');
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
        $options = SystemHelper::maritalStatuses();

        if ($request->filled('search')) {
            $search = $request->input('search');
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
        $options = SystemHelper::activityLogEvents();

        if ($request->filled('search')) {
            $search = $request->input('search');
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
        $options = SystemHelper::activityLogSubjectTypes();

        if ($request->filled('search')) {
            $search = $request->input('search');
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

    public function mediaRoles(Request $request): array
    {
        $options = MediaHelper::mediaRoles();

        if ($request->filled('search')) {
            $search = strtolower($request->input('search'));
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

    public function mediaMediaLibraryMediaDisks(Request $request): array
    {
        $options = SystemHelper::mediaMediaLibraryMediaDisks();

        if ($request->filled('search')) {
            $search = $request->input('search');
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

    public function users(Request $request): array
    {
        $query = User::query()
            ->where('is_administrator', true)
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

    public function medias(Request $request): array
    {
        $query = Media::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('custom_properties->alt', 'like', "%{$search}%")
                    ->orWhere('custom_properties->caption', 'like', "%{$search}%");
            });
        }

        if ($request->filled('media_type')) {
            $query->where('mime_type', 'like', $request->input('media_type') . '%');
        }

        $records = $query
            ->orderByDesc('id')
            ->paginate($request->input('per_page', 25));

        $items = $records->map(fn($media) => [
            'id'              => $media->id,
            'name'            => $media->name,
            'slug'            => $media->slug,
            'caption'         => $media->getCustomProperty('caption'),
            'alt'             => $media->getCustomProperty('alt'),
            'media_type'      => $media->getTypeFromMime(),
            'media_mime_type' => $media->mime_type,
            'url'             => $media->getUrl(),
        ]);

        return [
            'items'        => $items,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
        ];
    }

    public function mediaModels(Request $request): array
    {
        $items = Media::distinct()
            ->pluck('model_type')
            ->map(fn($type) => [
                'name' => class_basename($type),
                'id'   => $type,
            ])
            ->toArray();

        return [
            'items'        => $items,
            'total'        => count($items),
            'current_page' => 1,
            'last_page'    => 1,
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

    public function mediaCollections(Request $request): array
    {
        $items = Media::distinct()
            ->pluck('collection_name')
            ->map(fn($name) => [
                'name' => $name,
                'id'   => $name,
            ])
            ->toArray();

        return [
            'items'        => $items,
            'total'        => count($items),
            'current_page' => 1,
            'last_page'    => 1,
        ];
    }

    public function uploadTypes(Request $request): array
    {
        $options = SystemHelper::uploadTypes();

        if ($request->filled('search')) {
            $search = $request->input('search');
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
            ->paginate($request->input('per_page', 2));

        $items = self::formatCategoryTree($paginator->getCollection());

        return [
            'items'        => $items,
            'current_page' => $paginator->currentPage(),
            'last_page'    => $paginator->lastPage(),
            'per_page'     => $paginator->perPage(),
        ];
    }

    public function user(int|string $slugOrId): User
    {
        return User::where('id', $slugOrId)
            ->orWhere('slug', $slugOrId)
            ->firstOrFail();
    }

    public function uploadCategory(int|string $slugOrId): UploadCategory
    {
        return UploadCategory::where('id', $slugOrId)
            ->orWhere('slug', $slugOrId)
            ->firstOrFail();
    }

    public function mediaModel(string $model, int|string $slugOrId): Model
    {
        $modelClass = str_replace('\\\\', '\\', $model);

        if (! class_exists($modelClass) || ! is_subclass_of($modelClass, Model::class)) {
            abort(400, 'Invalid model class.');
        }

        return $modelClass::where('id', $slugOrId)
            ->orWhere('slug', $slugOrId)
            ->firstOrFail();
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
}
