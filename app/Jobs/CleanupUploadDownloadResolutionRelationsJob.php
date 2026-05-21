<?php
namespace App\Jobs;

use App\Models\UploadDownloadResolution;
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

class CleanupUploadDownloadResolutionRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $uploadDownloadResolutionId;

    public function __construct(int $uploadDownloadResolutionId)
    {
        $this->uploadDownloadResolutionId = $uploadDownloadResolutionId;
    }

    public function uniqueId(): string
    {
        return "cleanup-upload-download-resolution-relations-{$this->uploadDownloadResolutionId}";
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
        $uploadDownloadResolution = UploadDownloadResolution::find($this->uploadDownloadResolutionId);

        if ($uploadDownloadResolution && $uploadDownloadResolution->activities()->exists()) {

            try {
                DB::transaction(function () use ($uploadDownloadResolution) {
                    LogBatch::startBatch();

                    $uploadDownloadResolution->activities()->delete();

                    LogBatch::endBatch();
                });

            } catch (Exception $ex) {

                Log::error("Fail to cleanup upload download resolution relations.", [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
