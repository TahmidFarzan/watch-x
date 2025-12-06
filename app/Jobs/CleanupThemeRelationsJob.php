<?php
namespace App\Jobs;

use App\Models\Theme;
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

class CleanupThemeRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $themeId;

    public function __construct(int $themeId)
    {
        $this->themeId = $themeId;
    }

    public function uniqueId(): string
    {
        return "cleanup-theme-relations-{$this->themeId}";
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
        $theme = Theme::find($this->themeId);

        if ($theme && $theme->activities()->exists()) {
            DB::beginTransaction();
            try {
                LogBatch::startBatch();

                $theme->activities()->delete();

                LogBatch::endBatch();
                DB::commit();

            } catch (Exception $ex) {
                DB::rollback();

                Log::error("Fail to cleanup theme relations.", [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
