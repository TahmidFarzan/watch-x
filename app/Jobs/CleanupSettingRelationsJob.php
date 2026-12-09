<?php
namespace App\Jobs;

use App\Models\Setting;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use romanzipp\QueueMonitor\Traits\IsMonitored;
use Spatie\Activitylog\Facades\LogBatch;

class CleanupSettingRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $settingId;

    public function __construct(int $settingId)
    {
        $this->settingId = $settingId;
    }

    public function uniqueId(): string
    {
        return "cleanup-setting-relations-{$this->settingId}";
    }

    public function retryAfter()
    {
        return 60;
    }

    public function backoff()
    {
        return [61, 123, 185];
    }

    public function handle(): void
    {
        $setting = Setting::find($this->settingId);

        if ($setting && $setting->activities()->exists()) {
            try {
                DB::transaction(function () use ($setting) {
                    $setting->activities()->delete();
                });
            } catch (Exception $ex) {
                Log::error('Fail to cleanup setting relations.', [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
