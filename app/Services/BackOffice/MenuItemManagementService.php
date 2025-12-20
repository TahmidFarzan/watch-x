<?php

namespace App\Services\BackOffice;

use App\Http\Requests\MenuItemRequest;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\UploadCategory;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\Activitylog\Facades\LogBatch;

class MenuItemManagementService
{
    public function new(): MenuItem
    {
        return new MenuItem();
    }

    public function findBySlug(Menu $menu, string $slug): MenuItem
    {
        return $menu->menuItems->where('slug', $slug)->firstOrFail();
    }

    public function loadRelations(MenuItem $item): MenuItem
    {
        $item->load([
            'menu',
            'parent',
            'menuModel',
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);

        $item->updated_by = $item->updatedBy() ?? null;

        if ($item->menuModel) {
            $item->menu_model_name = class_basename($item->menuModel);
        }

        return $item;
    }

    public function search(Menu $menu, Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $query = MenuItem::query();

        if ($request->filled('created_by_id')) {
            $query->where('created_by_id', $request->input('created_by_id'));
        }

        if ($request->filled('date')) {
            $date = $request->input('date');
            $date = is_string($date) ? new \DateTime($date) : $date;
            $query->whereDate('created_at', '<=', $date);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        return $query
            ->where('menu_id', $menu->id)
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function save(MenuItemRequest $request, Menu $menu, MenuItem $item): array
    {
        DB::beginTransaction();

        try {
            $isCreate = empty($item->id);

            LogBatch::startBatch();

            $item->menu_id = $menu->id;
            $item->name = $request->input('name');
            $item->position = $this->setPosition($menu, $item, $request->input('position'));
            $item->is_custom = (bool) $request->input('is_custom');
            $item->is_only_guest = (bool) $request->input('is_only_guest');
            $item->is_only_auth = (bool) $request->input('is_only_auth');
            $item->url = $request->input('is_custom') ? $request->input('url', '#') : null;
            $item->parent_id = $request->boolean('has_parent') ? $request->input('parent_id') : null;

            $item->menu_model_type = null;
            $item->menu_model_id = null;

            if (!$request->input('is_custom') && $request->filled('menu_model')) {
                $modelType = $request->input('menu_model');
                $modelIdField = Str::snake($modelType) . '_id';

                if ($request->filled($modelIdField)) {
                    $model = $this->resolveMenuModel($modelType, $request->input($modelIdField));

                    if ($model) {
                        $item->menu_model_type = $model->getMorphClass();
                        $item->menu_model_id = $model->id;
                    }
                }
            }

            if ($isCreate) {
                $item->created_by_id = $item->created_by_id ?? Auth::id();
            }

            $item->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.menu_item.save.success'),
            ];
        } catch (Exception $ex) {
            DB::rollBack();

            Log::error('Menu item save failed.', [
                'exception' => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.menu_item.save.failed'),
            ];
        }
    }

    public function delete(Menu $menu, MenuItem $item): array
    {
        DB::beginTransaction();

        try {
            LogBatch::startBatch();

            $item->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.menu_item.delete.success'),
            ];
        } catch (Exception $ex) {
            DB::rollBack();

            Log::error('Menu item delete failed.', [
                'exception' => $ex,
                'request_data' => $item,
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.menu_item.delete.failed'),
            ];
        }
    }

    private function resolveMenuModel(string $model, int $modelId)
    {
        return match ($model) {
            'UploadCategory' => UploadCategory::find($modelId),
            default => UploadCategory::find($modelId),
        };
    }

    private function setPosition(Menu $menu, MenuItem $item, $position = null): int
    {
        if (!($position === null )&& $position === $item->position) {
            return $item->position;
        }

        if ($position === null) {
            return $menu->menuItems->max('position') + 1;
        }

        return $position;
    }
}
