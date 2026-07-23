<?php
namespace App\Services\BackOffice;

use App\Http\Requests\ThemeRequest;
use App\Models\Theme;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ThemeService
{
    public function new (): Theme
    {
        return new Theme();
    }

    public function findBySlug(string $slug): Theme
    {
        $theme = Theme::with([
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
            'latestActivityLog',
            'latestActivityLog.causer',
        ])->where('slug', $slug)->firstOrFail();


        return $theme;
    }

    public function findByGroupAndLabel(string $group, string $label): Theme
    {
        $theme = Theme::with([
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ])->where('group', $group)->where('label', $label)->firstOrFail();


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

            DB::transaction(function () use ($request, $theme) {
                $theme->value = $request->input("value");
                $theme->save();
            });
            return [
                'status'  => 'success',
                'message' => __("status-messages.theme.update.success"),
            ];
        } catch (Exception $exception) {
            Log::error("Failed to update theme.", [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.theme.update.failed'),
            ];
        }
    }
}
