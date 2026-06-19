<?php
namespace Tests\Unit\Jobs;

use App\Jobs\CleanupMenuItemRelationsJob;
use Spatie\Activitylog\Models\Activity;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CleanupMenuItemRelationsJobTest extends TestCase
{
    use RefreshDatabase;

    protected Menu $menu;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->menu = Menu::factory()->create();
    }

    public function test_deletes_menu_item_activities()
    {
        $menuItems = MenuItem::factory(3)->create([
            'menu_id' => $this->menu->id,
        ]);

        $this->assertTrue(
            Activity::where('subject_type', MenuItem::class)->exists()
        );

        foreach ($menuItems as $menuItem) {
            (new CleanupMenuItemRelationsJob($menuItem->id))->handle();
        }

        $this->assertFalse(
            Activity::where('subject_type', MenuItem::class)->exists()
        );
    }

    public function test_handles_missing_menu_item_gracefully()
    {
        (new CleanupMenuItemRelationsJob(999999))->handle();

        $this->assertTrue(true);
    }
}
