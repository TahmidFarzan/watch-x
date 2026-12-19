<?php
namespace App\Services\BackOffice;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Helpers\SettingHelper;
use App\Http\Requests\GoogleAdsenceRequest;
use App\Models\GoogleAdsence;
use App\Services\Cache\SettingCacheService;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GoogleAdsenceService
{
    public SettingCacheService $settingCacheService;

    public function __construct(SettingCacheService $settingCacheService)
    {
        $this->settingCacheService = $settingCacheService;
    }

    public function new(): GoogleAdsence
    {
        return new GoogleAdsence();
    }

    public function findBySlug(string $slug): GoogleAdsence
    {
        $googleAdsence = GoogleAdsence::with([
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
            'latestActivityLog',
            'latestActivityLog.causer',
        ])->where('slug', $slug)->firstOrFail();

        return $googleAdsence;
    }

    public function search(Request $request): LengthAwarePaginator
    {
        $perPage = 10;

        $query = GoogleAdsence::query();

        if ($request->filled('per_page')) {
            $perPage = (int) $request->input('per_page', $perPage);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('position')) {
            $query->where('position', $request->input('position'));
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
            $search = $request->input('search');

            $query->where(function ($searchQuery) use ($search) {
                $searchQuery
                    ->where('name', 'like', '%' . $search . '%')
                    ->orWhere('slot_id', 'like', '%' . $search . '%');
            });
        }

        return $query
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function save(GoogleAdsenceRequest $request, GoogleAdsence $googleAdsence): array
    {
        try {
            $isNew = ! isset($googleAdsence->id);

            DB::transaction(function () use ($request, $googleAdsence, $isNew) {
                $googleAdSetting = $this->settingCacheService->getGoogleAdSetting(
                    CacheHelper::SCOPE_LAYOUT,
                    CacheServerHelper::sixHoursInSecond
                );
                $themeSetting = $this->settingCacheService->getThemeSetting(
                    CacheHelper::SCOPE_LAYOUT,
                    CacheServerHelper::sixHoursInSecond
                );

                $googleAdsenceClientId = data_get(
                    $googleAdSetting?->options,
                    SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID,
                    data_get(
                        $themeSetting?->options,
                        'google-ad.' . SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID,
                        config('util.google-ad.test_client_id')
                    )
                );

                $googleAdsence->name                      = $request->input('name');
                $googleAdsence->slot_id                   = $request->input('slot_id');
                $googleAdsence->client_id                 = $googleAdsenceClientId ?: config('util.google-ad.test_client_id');
                $googleAdsence->type                      = $request->input('type');
                $googleAdsence->position                  = $request->input('position');
                $googleAdsence->use_full_width_responsive = $request->boolean('use_full_width_responsive') ? true : false;

                if ($isNew) {
                    $googleAdsence->created_by_id = $googleAdsence->created_by_id ?? Auth::id();
                }

                $googleAdsence->save();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.google-adsence.save.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Google adsence save failed.', [
                'exception'    => $exception,
                'request_data' => $request->input(),
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.google-adsence.save.failed'),
            ];
        }
    }

    public function delete(GoogleAdsence $googleAdsence): array
    {
        try {
            DB::transaction(function () use ($googleAdsence) {
                $googleAdsence->delete();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.google-adsence.delete.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Google adsence delete failed.', [
                'exception'    => $exception,
                'request_data' => $googleAdsence,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.google-adsence.delete.failed'),
            ];
        }
    }
}
