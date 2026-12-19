<?php

namespace App\Services\BackOffice;

use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use App\Helpers\SettingHelper;
use App\Helpers\ArtisanCommandHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Exception;

class SettingService
{
    public function new(): Setting
    {
        return new Setting();
    }

    public function find(string $slug): Setting
    {
        return Setting::with([
            'activityLogs' => fn($query) => $query->latest()->limit(10),
            'activityLogs.causer',

            'latestActivityLog',
            'latestActivityLog.causer',
        ])->where('slug', $slug)->firstOrFail();
    }

    public function findByName(string $name): Setting
    {
        $setting = Setting::with([
            'activityLogs' => fn($query) => $query->latest()->limit(10),
            'activityLogs.causer',

            'latestActivityLog',
            'latestActivityLog.causer',
        ])->where('name', $name)->first();

        if ($setting) {
            return $setting;
        }

        $options = match ($name) {
            SettingHelper::NAME_GOOGLE_SEO_SETTING => SettingHelper::googleSEOOptions(),
            SettingHelper::NAME_GOOGLE_AD_SETTING => SettingHelper::googleADOptions(),
            default => SettingHelper::themeOptions(),
        };

        if ($name === SettingHelper::NAME_GOOGLE_AD_SETTING) {
            $themeSetting = Setting::where('name', SettingHelper::NAME_THEME_SETTING)->first();
            $legacyGroup = is_array($themeSetting?->options) ? data_get($themeSetting->options, 'google-ad') : null;

            if (is_array($legacyGroup) && ! empty($legacyGroup)) {
                $options[SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE] = data_get(
                    $legacyGroup,
                    SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE,
                    data_get($legacyGroup, 'google_ad_enable', $options[SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE])
                );
                $options[SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID] = data_get(
                    $legacyGroup,
                    SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID,
                    data_get($legacyGroup, 'google_adsence_client_id', $options[SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID])
                );
            } else {
                $legacy = Setting::where('name', 'Google Ads Setting')->first();
                $legacyOptions = is_array($legacy?->options) ? $legacy->options : [];

                if (! empty($legacyOptions)) {
                    $options[SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE] = data_get(
                        $legacyOptions,
                        'show_google_ad.value',
                        data_get($legacyOptions, 'show_google_ad', data_get($legacyOptions, 'show-google-ad.value', data_get($legacyOptions, 'show-google-ad', $options[SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE])))
                    );
                    $options[SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID] = data_get(
                        $legacyOptions,
                        'google_adsence_client_id.value',
                        data_get($legacyOptions, 'google_adsence_client_id', data_get($legacyOptions, 'google-adsence-client-id.value', data_get($legacyOptions, 'google-adsence-client-id', $options[SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID])))
                    );
                }
            }
        }

        return Setting::create([
            'name' => $name,
            'options' => $options,
        ]);
    }

    public function findTheme(): Setting
    {
        return $this->findByName(SettingHelper::NAME_THEME_SETTING);
    }

    public function findGoogleSEO(): Setting
    {
        return $this->findByName(SettingHelper::NAME_GOOGLE_SEO_SETTING);
    }

    public function findGoogleAd(): Setting
    {
        return $this->findByName(SettingHelper::NAME_GOOGLE_AD_SETTING);
    }

    public function queueStart(): array
    {
        try {
            ArtisanCommandHelper::queueWorkStartCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.flush_monitor.start.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to start queue monitor.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.flush_monitor.start.failed'),
            ];
        }
    }

    public function queueRestart(): array
    {
        try {
            ArtisanCommandHelper::queueWorkReStartCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.flush_monitor.restart.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to restart queue monitor.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.flush_monitor.restart.failed'),
            ];
        }
    }

    public function queueClear(): array
    {
        try {
            ArtisanCommandHelper::queueClearCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.flush_monitor.clear.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to clear queue monitor.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.flush_monitor.clear.failed'),
            ];
        }
    }

    public function queueFlush(): array
    {
        try {
            ArtisanCommandHelper::queueFlushCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.flush_monitor.purge.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to flush queue monitor.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.flush_monitor.purge.failed'),
            ];
        }
    }

    public function queueMonitorPurge(): array
    {
        try {
            ArtisanCommandHelper::queueMonitorPurgeCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.queue_monitor.purge.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to purge queue monitor.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.queue_monitor.purge.failed'),
            ];
        }
    }

    public function queueMonitorStale(): array
    {
        try {
            ArtisanCommandHelper::queueMonitorStaleCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.queue_monitor.stale.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to stale queue monitor.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.queue_monitor.stale.failed'),
            ];
        }
    }

    public function scheduleStart(): array
    {
        try {
            ArtisanCommandHelper::scheduleWorkCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.schedule.start.success'),
            ];
        } catch (Exception $ex) {
            Log::error('Failed to start schedule.', [
                'exception' => $ex->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.schedule.start.failed'),
            ];
        }
    }

    public function scheduleStop(): array
    {
        try {
            ArtisanCommandHelper::scheduleInterruptCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.schedule.stop.success'),
            ];
        } catch (Exception $ex) {
            Log::error('Failed to stop schedule.', [
                'exception' => $ex->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.schedule.stop.failed'),
            ];
        }
    }

    public function saveAdsTxt(Request $request): array
    {
        try {
            $filePath = 'public/ads.txt';
            $directory = dirname(storage_path('app/' . $filePath));

            if (! File::isDirectory($directory)) {
                if (! File::makeDirectory($directory, 0755, true)) {
                    return [
                        'status' => 'error',
                        'message' => __('status-messages.setting.ads_txt.failed_directory_not_writable'),
                    ];
                }
            }

            if (! File::isWritable($directory)) {
                return [
                    'status' => 'error',
                    'message' => __('status-messages.setting.ads_txt.failed_directory'),
                ];
            }

            if ($request->filled('ads_txt')) {
                Storage::put($filePath, $request->input('ads_txt'));
            }

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.ads_txt.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to save ads.txt.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.ads_txt.failed'),
            ];
        }
    }

    public function saveRobotsTxt(Request $request): array
    {
        try {
            $filePath = 'public/robots.txt';
            $directory = dirname(storage_path('app/' . $filePath));

            if (! File::isDirectory($directory)) {
                if (! File::makeDirectory($directory, 0755, true)) {
                    return [
                        'status' => 'error',
                        'message' => __('status-messages.setting.robots_txt.failed_directory_not_writable'),
                    ];
                }
            }

            if (! File::isWritable($directory)) {
                return [
                    'status' => 'error',
                    'message' => __('status-messages.setting.robots_txt.failed_directory'),
                ];
            }

            if ($request->filled('robots_txt')) {
                Storage::put($filePath, $request->input('robots_txt'));
            }

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.robots_txt.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to save robots.txt.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.robots_txt.failed'),
            ];
        }
    }

    public function getAdsTxt(): string
    {
        return Storage::exists('public/ads.txt')
            ? Storage::get('public/ads.txt')
            : '';
    }

    public function getRobotsTxt(): string
    {
        return Storage::exists('public/robots.txt')
            ? Storage::get('public/robots.txt')
            : '';
    }

    public function saveThemeSetting(SettingRequest $request, Setting $themeSetting): array
    {
        try {
            $themeSetting->options = $this->compareAndUpdateGroupOptions(SettingHelper::themeOptions(), $themeSetting->options ?? [], $request->validated());
            $themeSetting->save();

            return [
                'status' => 'success',
                'message' => __('status-messages.theme.update.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to save theme setting.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.theme.update.failed'),
            ];
        }
    }

    public function saveGoogleSEOSetting(SettingRequest $request, Setting $googleSEOSetting): array
    {
        try {
            $googleSEOSetting->options = $this->compareAndUpdateFlatOptions(SettingHelper::googleSEOOptions(), $googleSEOSetting->options ?? [], $request->validated());
            $googleSEOSetting->save();

            return [
                'status' => 'success',
                'message' => __('status-messages.google_seo.update.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to save google seo setting.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.google_seo.update.failed'),
            ];
        }
    }

    public function saveGoogleADSetting(SettingRequest $request, Setting $googleADSetting): array
    {
        try {
            $googleADSetting->options = $this->compareAndUpdateFlatOptions(SettingHelper::googleADOptions(), $googleADSetting->options ?? [], $request->validated());
            $googleADSetting->save();

            return [
                'status' => 'success',
                'message' => __('status-messages.google_ad.update.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to save google ad setting.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.google_ad.update.failed'),
            ];
        }
    }

    private static function compareAndUpdateGroupOptions(array $defaultOptions, array $currentOptions, array $validatedData): array
    {
        foreach ($defaultOptions as $defaultOptionGroup => $defaultOption) {
            if (! isset($currentOptions[$defaultOptionGroup]) || ! is_array($currentOptions[$defaultOptionGroup])) {
                $currentOptions[$defaultOptionGroup] = [];
            }

            foreach ($defaultOption as $optionInput => $defaultValue) {
                if (! array_key_exists($optionInput, $currentOptions[$defaultOptionGroup])) {
                    $currentOptions[$defaultOptionGroup][$optionInput] = $defaultValue;
                }

                if (array_key_exists($optionInput, $validatedData)) {
                    $currentOptions[$defaultOptionGroup][$optionInput] = $validatedData[$optionInput];
                }
            }
        }

        return $currentOptions;
    }

    private static function compareAndUpdateFlatOptions(array $defaultOptions, array $currentOptions, array $validatedData): array
    {
        foreach ($defaultOptions as $defaultOptionInput => $defaultValue) {
            if (! array_key_exists($defaultOptionInput, $currentOptions)) {
                $currentOptions[$defaultOptionInput] = $defaultValue;
            }

            if (array_key_exists($defaultOptionInput, $validatedData)) {
                $currentOptions[$defaultOptionInput] = $validatedData[$defaultOptionInput];
            }
        }

        return $currentOptions;
    }
}
