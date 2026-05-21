<?php
namespace App\Jobs;

use App\Models\Menu;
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

class CleanupMenuRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $menuId;

    public function __construct(int $menuId)
    {
        $this->menuId = $menuId;
    }

    public function uniqueId(): string
    {
        return "cleanup-menu-relations-{$this->menuId}";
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
        $menu = Menu::find($this->menuId);

        if ($menu && ($menu->activities()->exists() || $menu->menuItems()->exists() || $menu->themeTopbarMenus()->exists() || $menu->themeHeaderMenus()->exists() || $menu->themeFooterMenus()->exists())) {

            try {

                DB::transaction(function () use ($menu) {
                    LogBatch::startBatch();

                    if ($menu->activities()->exists()) {
                        $menu->activities()->delete();
                    }

                    if ($menu->menuItems()->exists()) {
                        $menu->menuItems()->delete();
                    }

                    if ($menu->themeTopbarMenus()->exists()) {
                        $menu->themeTopbarMenus()->delete();
                    }

                    if ($menu->themeHeaderMenus()->exists()) {
                        $menu->themeHeaderMenus()->delete();
                    }

                    if ($menu->themeFooterMenus()->exists()) {
                        $menu->themeFooterMenus()->delete();
                    }

                    LogBatch::endBatch();
                });
            } catch (Exception $ex) {

                Log::error("Fail to cleanup menu relations.", [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
