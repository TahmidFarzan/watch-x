<?php
namespace App\Jobs;

use App\Models\UploadCategory;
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

class CleanupUploadCategoryRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $uploadCategoryId;

    public function __construct(int $uploadCategoryId)
    {
        $this->uploadCategoryId = $uploadCategoryId;
    }

    public function uniqueId(): string
    {
        return "cleanup-upload-category-relations-{$this->uploadCategoryId}";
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
        $uploadCategory = UploadCategory::find($this->uploadCategoryId);

        if ($uploadCategory && ($uploadCategory->activities()->exists() || ($uploadCategory->getMedia($uploadCategory->media_collection_name)->count() > 0) || ($uploadCategory->descendants()->count() > 0))) {
            DB::beginTransaction();
            try {
                LogBatch::startBatch();

                if ($uploadCategory->activities()->exists() > 0) {
                    $uploadCategory->activities()->delete();
                }

                if ($uploadCategory->getMedia($uploadCategory->media_collection_name)->count() > 0) {
                    $uploadCategory->clearMediaCollection($uploadCategory->media_collection_name);
                }

                if ($uploadCategory->descendants()->count() > 0) {
                    $uploadCategory->descendants()->delete();
                }

                LogBatch::endBatch();
                DB::commit();

            } catch (Exception $ex) {
                DB::rollback();

                Log::error("Fail to cleanup upload category relations.", [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
