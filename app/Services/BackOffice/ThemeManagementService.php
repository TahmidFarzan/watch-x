<?php
namespace App\Services\BackOffice;

use App\Http\Requests\ThemeRequest;
use App\Models\Theme;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\Activitylog\Facades\LogBatch;

class ThemeManagementService
{
    public function new (): Theme
    {
        return new Theme();
    }

    public function findBySlug(string $slug): Theme
    {
        return Theme::where('slug', $slug)->firstOrFail();
    }

    public function loadRelations(Theme $theme): Theme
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

    public function search(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $query = Theme::query();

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

        return $query->orderBy('id', 'desc')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function save(ThemeRequest $request, Theme $theme): array
    {
        try {
            $isNew = ! isset($theme->id);

            DB::transaction(function () use ($request, $theme, $isNew) {
                LogBatch::startBatch();

                $theme->name           = $request->input('name');
                $theme->topbar_menu_id = $request->input('topbar_menu_id');
                $theme->header_menu_id = $request->input('header_menu_id');
                $theme->footer_menu_id = $request->input('footer_menu_id');
                $theme->is_active      = $request->boolean('is_active');

                if ($isNew) {
                    $theme->created_by_id = $theme->created_by_id ?? Auth::id();
                }

                $theme->save();

                $this->syncActiveTheme($theme);

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.theme.save.success'),
            ];
        } catch (Exception $ex) {

            Log::error('Theme save failed.', [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.theme.save.failed'),
            ];
        }
    }

    public function active(Theme $theme): array
    {
        try {

            DB::transaction(function () use ($theme) {
                LogBatch::startBatch();

                $theme->is_active = true;
                $theme->save();

                $this->syncActiveTheme($theme);

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.theme.active.success'),
            ];
        } catch (Exception $ex) {

            Log::error('Theme active failed.', [
                'exception'    => $ex,
                'request_data' => $theme,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.theme.active.failed'),
            ];
        }
    }

    public function inactive(Theme $theme): array
    {
        $activeCount = Theme::where('is_active', true)
            ->whereNot('id', $theme->id)
            ->count();

        if ($activeCount === 0) {
            return [
                'status'  => 'error',
                'message' => __('status-messages.theme.warning.at_least_one_active'),
            ];
        }

        try {
            DB::transaction(function () use ($theme) {
                LogBatch::startBatch();

                $theme->is_active = false;
                $theme->save();

                $this->syncActiveTheme($theme);

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.theme.inactive.success'),
            ];
        } catch (Exception $ex) {

            Log::error('Theme inactive failed.', [
                'exception'    => $ex,
                'request_data' => $theme,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.theme.inactive.failed'),
            ];
        }
    }

    public function delete(Theme $theme): array
    {
        if ($theme->is_active) {
            return [
                'status'  => 'error',
                'message' => __('status-messages.theme.warning.theme_is_active'),
            ];
        }

        try {
            DB::transaction(function () use ($theme) {
                LogBatch::startBatch();

                $theme->delete();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.theme.delete.success'),
            ];
        } catch (Exception $ex) {
            Log::error('Theme delete failed.', [
                'exception'    => $ex,
                'request_data' => $theme,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.theme.delete.failed'),
            ];
        }
    }

    private function syncActiveTheme(Theme $theme)
    {
        if ($theme->is_active) {
            Theme::whereNot('id', $theme->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);
        }
    }
}
