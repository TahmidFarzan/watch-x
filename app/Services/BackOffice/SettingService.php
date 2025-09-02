<?php
namespace App\Services\BackOffice;

use App\Contracts\Service\BackOffice\SettingServiceContract;
use App\Helpers\ArtisanCommandHelper;
use App\Helpers\EnvEditorHelper;
use App\Helpers\MediaHelper;
use App\Http\Requests\SettingRequest;
use App\Models\Media;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Fluent;
use Illuminate\Support\Str;
use Exception;

class SettingService implements SettingServiceContract
{
    public function settings(): Collection
    {
        return Setting::all();
    }

    public function setting(string $slug): Fluent
    {
        return Setting::firstOrFail("slug", $slug);
    }

    public function queueStart(): array
    {
        try {

            ArtisanCommandHelper::queueWorkStartCMD();

            return [
                "status"  => "success",
                "message" => __("status-messages.setting.flush_monitor.start.success"),
            ];

        } catch (Exception $ex) {
            Log::error("Failed to start queue monitor.", [
                'exception' => $ex->getMessage(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.setting.flush_monitor.start.failed"),
            ];
        }
    }

    public function queueReStart(): array
    {
        try {
            ArtisanCommandHelper::queueWorkReStartCMD();

            return [
                "status"  => "success",
                "message" => __("status-messages.setting.flush_monitor.restart.success"),
            ];

        } catch (Exception $ex) {
            Log::error("Failed to restart queue monitor.", [
                'exception' => $ex->getMessage(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.setting.flush_monitor.restart.failed"),
            ];
        }
    }

    public function queueClear(): array
    {
        try {

            ArtisanCommandHelper::queueClearCMD();

            return [
                "status"  => "success",
                "message" => __("status-messages.setting.flush_monitor.clear.success"),
            ];

        } catch (Exception $ex) {
            Log::error("Failed to clear queue monitor.", [
                'exception' => $ex->getMessage(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.setting.flush_monitor.clear.failed"),
            ];
        }
    }

    public function queueFlush(): array
    {
        try {

            ArtisanCommandHelper::queueFlushCMD();

            return [
                "status"  => "success",
                "message" => __("status-messages.setting.flush_monitor.purge.success"),
            ];

        } catch (Exception $ex) {
            Log::error("Failed to flush queue monitor.", [
                'exception' => $ex->getMessage(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.setting.flush_monitor.purge.failed"),
            ];
        }
    }

    public function queueMonitorPurge(): array
    {
        try {

            ArtisanCommandHelper::queueMonitorPurgeCMD();

            return [
                "status"  => "success",
                "message" => __("status-messages.setting.queue_monitor.purge.success"),
            ];

        } catch (Exception $ex) {
            Log::error("Failed to purge queue monitor.", [
                'exception' => $ex->getMessage(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.setting.queue_monitor.purge.failed"),
            ];
        }
    }

    public function queueMonitorStale(): array
    {
        try {

            ArtisanCommandHelper::queueMonitorStaleCMD();

            return [
                "status"  => "success",
                "message" => __("status-messages.setting.queue_monitor.stale.success"),
            ];

        } catch (Exception $ex) {
            Log::error("Failed to stale queue monitor.", [
                'exception' => $ex->getMessage(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.setting.queue_monitor.stale.failed"),
            ];
        }
    }

    public function storageLinkGenerate(): array
    {
        try {
            $publicStoragePath = public_path('storage');

            if (file_exists($publicStoragePath)) {
                if (is_link($publicStoragePath)) {
                    unlink($publicStoragePath);
                } elseif (is_dir($publicStoragePath)) {
                    File::deleteDirectory($publicStoragePath);
                }
            }

            ArtisanCommandHelper::storageLinkGenerateCMD();

            return [
                "status"  => "success",
                "message" => __("status-messages.setting.storage_link.success"),
            ];

        } catch (Exception $ex) {
            Log::error("Failed to generate storage link.", [
                'exception' => $ex->getMessage(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.setting.storage_link.failed"),
            ];
        }
    }

    public function settingSave(string $slug, SettingRequest $request): array
    {
        try {
            $setting = $this->setting($slug);

            $envOptions = $setting->env_options->toArray() ?? [];

            $inputs = $request->except(['_method', '_token']);

            foreach ($inputs as $input => $value) {
                if (array_key_exists($input, $envOptions)) {
                    $envOptions[$input] = $value;
                }
            }

            if ($setting->id === "App") {
                foreach (["logo", "favicon"] as $perItem) {
                    if ($request->hasFile($perItem)) {
                        $name = Str::replace('_', ' ', Str::title($perItem));
                        $role = ($perItem == "logo") ? MediaHelper::MEDIA_ROLE_APP_LOGO_IMAGE : MediaHelper::MEDIA_ROLE_APP_FAVICON_IMAGE;

                        $media = (new Media())
                            ->addNullModelMedia($request[$perItem])
                            ->usingName($name)
                            ->usingFileName($name)
                            ->withCustomProperties([
                                'caption' => env("APP_NAME"),
                                'alt'     => env("APP_NAME"),
                                'role'    => $role,
                            ])
                            ->toMediaCollection();

                        $envOptions["app_{$perItem}"] = $media->getUrl();
                    }
                }
            }

            if ((! ($envOptions == null) || ! empty($envOptions)) && (count($envOptions) > 0)) {
                EnvEditorHelper::updateEnv($envOptions);
            }

            return [
                "status"  => "success",
                "message" => __("status-messages.setting.setting.success"),
            ];

        } catch (Exception $ex) {
            Log::error("Failed to update setting.", [
                'exception'    => $ex->getMessage(),
                'request_data' => $request->all(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.setting.setting.failed"),
            ];
        }
    }

    public function adsTxtSave(Request $request): array
    {

        try {
            $filePath  = 'public/ads.txt';
            $directory = dirname(storage_path('app/' . $filePath));

            if (! File::isDirectory($directory)) {
                if (! File::makeDirectory($directory, 0755, true)) {
                    return [
                        "status"  => "error",
                        "message" => __("status-messages.setting.ads_txt.failed_directory_not_writable"),
                    ];
                }
            }

            if (! File::isWritable($directory)) {
                return [
                    "status"  => "error",
                    "message" => "Fail: Directory is not writable.",
                    "message" => __("status-messages.setting.ads_txt.failed_directory"),
                ];
            }

            if ($request->filled('ads_txt')) {
                $newContent = $request->input('ads_txt');
                Storage::put($filePath, $newContent);
            }

            return [
                "status"  => "success",
                "message" => __("status-messages.setting.ads_txt.success"),
            ];

        } catch (Exception $ex) {
            Log::error("Failed to save ads.txt.", [
                'exception'    => $ex->getMessage(),
                'request_data' => $request->all(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.setting.ads_txt.failed"),
            ];
        }
    }

    public function robotsTxtSave(Request $request): array
    {
        try {
            $filePath  = 'public/robots.txt';
            $directory = dirname(storage_path('app/' . $filePath));

            if (! File::isDirectory($directory)) {
                if (! File::makeDirectory($directory, 0755, true)) {
                    return [
                        "status"  => "error",
                        "message" => __("status-messages.setting.robots_txt.failed_directory_not_writable"),
                    ];
                }
            }

            if (! File::isWritable($directory)) {
                return [
                    "status"  => "error",
                    "message" => "Fail: Directory is not writable.",
                    "message" => __("status-messages.setting.robots_txt.failed_directory"),
                ];
            }

            if ($request->filled('robots_txt')) {
                $newContent = $request->input('robots_txt');
                Storage::put($filePath, $newContent);
            }

            return [
                "status"  => "success",
                "message" => __("status-messages.setting.robots_txt.success"),
            ];

        } catch (Exception $ex) {
            Log::error("Failed to save robots.txt.", [
                'exception'    => $ex->getMessage(),
                'request_data' => $request->all(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.setting.robots_txt.failed"),
            ];
        }
    }

    public function adsTxtFromAdsTxtFile(): string
    {
        $adsTxt = "";

        if (Storage::exists('public/ads.txt')) {
            $adsTxt = Storage::get('public/ads.txt');
        }

        return $adsTxt;
    }

    public function robotsTxtFromRobotsTxtFile(): string
    {
        $robotsTxt = "";

        if (Storage::exists('public/robots.txt')) {
            $robotsTxt = Storage::get('public/robots.txt');
        }

        return $robotsTxt;
    }
}
