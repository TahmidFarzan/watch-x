<?php
namespace App\Jobs;

use App\Models\Upload;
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

class CleanupUploadRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $uploadId;

    public function __construct(int $uploadId)
    {
        $this->uploadId = $uploadId;
    }

    public function uniqueId(): string
    {
        return "cleanup-upload-relations-{$this->uploadId}";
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
        $upload = Upload::find($this->uploadId);

        if ($upload && ($upload->activities()->exists() || ($upload->uploadDownloadLinks()->count() > 0) || ($upload->uploadTags()->count() > 0))) {

            try {
                DB::transaction(function () use ($upload) {
                    LogBatch::startBatch();

                    if ($upload->activities()->exists() > 0) {
                        $upload->activities()->delete();
                    }

                    if ($upload->uploadDownloadLinks()->count() > 0) {
                        $upload->uploadDownloadLinks()->delete();
                    }

                    if ($upload->uploadTags()->count() > 0) {
                        $upload->uploadTags()->detach();
                    }

                    LogBatch::endBatch();
                });

            } catch (Exception $ex) {
                Log::error("Fail to cleanup upload relations.", [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
