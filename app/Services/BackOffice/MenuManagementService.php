<?php
namespace App\Services\BackOffice;

use App\Http\Requests\MenuRequest;
use App\Models\Menu;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\Activitylog\Facades\LogBatch;

class MenuManagementService
{
    public function new (): Menu
    {
        return new Menu();
    }

    public function findBySlug(string $slug): Menu
    {
        return Menu::where('slug', $slug)->firstOrFail();
    }

    public function loadRelations(Menu $menu): Menu
    {
        $menu->load([
            'createdBy',
            'menuItems'  => fn($query)  => $query->latest()->take(5),
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
            'menuItems.parent',
        ]);

        $menu->updated_by = $menu->updatedBy() ?? null;

        return $menu;
    }

    public function search(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $query = Menu::query();

        if ($request->filled('status')) {
            $isActive = Str::lower($request->input('status')) === 'active';
            $query->where('is_active', $isActive);
        }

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
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function save(MenuRequest $request, Menu $menu): array
    {
        try {
            $isCreate = empty($menu->id);

            DB::transaction(function () use ($request, $menu, $isCreate) {
                LogBatch::startBatch();
                $menu->name      = $request->input('name');
                $menu->is_topbar = (bool) $request->input('is_topbar');
                $menu->is_header = (bool) $request->input('is_header');
                $menu->is_footer = (bool) $request->input('is_footer');
                $menu->is_active = (bool) $request->input('is_active');

                if ($isCreate) {
                    $menu->created_by_id = $menu->created_by_id ?? Auth::id();
                }

                $menu->save();
                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.menu.save.success'),
            ];
        } catch (Exception $ex) {

            Log::error('Menu save failed.', [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.menu.save.failed'),
            ];
        }
    }

    public function active(Menu $menu): array
    {
        try {

            DB::transaction(function () use ($menu) {
                LogBatch::startBatch();

                $menu->is_active = true;
                $menu->save();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.menu.active.success'),
            ];
        } catch (Exception $ex) {

            Log::error('Menu active failed.', [
                'exception'    => $ex,
                'request_data' => $menu,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.menu.active.failed'),
            ];
        }
    }

    public function inactive(Menu $menu): array
    {
        try {

            DB::transaction(function () use ($menu) {
                LogBatch::startBatch();

                $menu->is_active = false;
                $menu->save();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.menu.inactive.success'),
            ];
        } catch (Exception $ex) {

            Log::error('Menu inactive failed.', [
                'exception'    => $ex,
                'request_data' => $menu,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.menu.inactive.failed'),
            ];
        }
    }

    public function delete(Menu $menu): array
    {
        try {

            DB::transaction(function () use ($menu) {
                LogBatch::startBatch();

                $menu->delete();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.menu.delete.success'),
            ];
        } catch (Exception $ex) {

            Log::error('Menu delete failed.', [
                'exception'    => $ex,
                'request_data' => $menu,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.menu.delete.failed'),
            ];
        }
    }
}
