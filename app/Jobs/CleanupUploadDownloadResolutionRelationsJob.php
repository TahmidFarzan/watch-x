<?php
namespace App\Jobs;

use App\Models\UploadResolution;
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

class CleanupUploadResolutionRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $uploadResolutionId;

    public function __construct(int $uploadResolutionId)
    {
        $this->uploadResolutionId = $uploadResolutionId;
    }

    public function uniqueId(): string
    {
        return "cleanup-upload-resolution-relations-{$this->uploadResolutionId}";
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
        $uploadResolution = UploadResolution::find($this->uploadResolutionId);

        if ($uploadResolution && $uploadResolution->activities()->exists()) {
            DB::beginTransaction();
            try {
                LogBatch::startBatch();

                $uploadResolution->activities()->delete();

                LogBatch::endBatch();
                DB::commit();

            } catch (Exception $ex) {
                DB::rollback();

                Log::error("Fail to cleanup upload resolution relations.", [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
