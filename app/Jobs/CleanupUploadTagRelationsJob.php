<?php
namespace App\Jobs;

use App\Models\UploadTag;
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

class CleanupUploadTagRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $uploadTagId;

    public function __construct(int $uploadTagId)
    {
        $this->uploadTagId = $uploadTagId;
    }

    public function uniqueId(): string
    {
        return "cleanup-upload-tag-relations-{$this->uploadTagId}";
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
        $uploadTag = UploadTag::find($this->uploadTagId);

        if ($uploadTag && $uploadTag->activities()->exists()) {
            DB::beginTransaction();
            try {
                LogBatch::startBatch();

                $uploadTag->activities()->delete();

                LogBatch::endBatch();
                DB::commit();

            } catch (Exception $ex) {
                DB::rollback();

                Log::error("Fail to cleanup upload tag relations.", [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
