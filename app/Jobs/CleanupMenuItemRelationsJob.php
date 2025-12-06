<?php
namespace App\Jobs;

use App\Models\MenuItem;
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

class CleanupMenuItemRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $menuItemId;

    public function __construct(int $menuItemId)
    {
        $this->menuItemId = $menuItemId;
    }

    public function uniqueId(): string
    {
        return "cleanup-menu-item-relations-{$this->menuItemId}";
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
        $menuItem = MenuItem::find($this->menuItemId);

        if ($menuItem && $menuItem->activities()->exists()) {
            DB::beginTransaction();
            try {
                LogBatch::startBatch();

                $menuItem->activities()->delete();

                LogBatch::endBatch();
                DB::commit();

            } catch (Exception $ex) {
                DB::rollback();

                Log::error("Fail to cleanup menu item relations.", [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
