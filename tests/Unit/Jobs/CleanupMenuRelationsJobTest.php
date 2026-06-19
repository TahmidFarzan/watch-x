<?php

namespace Tests\Unit\Jobs;

use App\Jobs\CleanupMenuRelationsJob;
use Spatie\Activitylog\Models\Activity;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CleanupMenuRelationsJobTest extends TestCase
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

    public function test_it_cleans_all_menu_relations()
    {
        MenuItem::factory(3)->create([
            'menu_id' => $this->menu->id,
        ]);

        if (method_exists($this->menu, 'themeTopbarMenus')) {
            $this->menu->themeTopbarMenus()->createMany([
                [
                    'name' => 'Topbar 1',
                    "created_by_id" => $this->administrator->id
                ],
            ]);
        }

        if (method_exists($this->menu, 'themeHeaderMenus')) {
            $this->menu->themeHeaderMenus()->createMany([
                [
                    'name' => 'Header 1',
                    "created_by_id" => $this->administrator->id
                ],
            ]);
        }

        if (method_exists($this->menu, 'themeFooterMenus')) {
            $this->menu->themeFooterMenus()->createMany([
                [
                    'name' => 'Footer 1',
                    "created_by_id" => $this->administrator->id
                ],
            ]);
        }

        // Assert preconditions
        $this->assertTrue(
            Activity::where('subject_type', Menu::class)->where('subject_id', $this->menu->id)->exists()
        );

        $this->assertTrue($this->menu->menuItems()->exists());

        (new CleanupMenuRelationsJob($this->menu->id))->handle();

        $this->assertFalse($this->menu->fresh()->menuItems()->exists());

        if (method_exists($this->menu, 'themeTopbarMenus')) {
            $this->assertFalse($this->menu->fresh()->themeTopbarMenus()->exists());
        }

        if (method_exists($this->menu, 'themeHeaderMenus')) {
            $this->assertFalse($this->menu->fresh()->themeHeaderMenus()->exists());
        }

        if (method_exists($this->menu, 'themeFooterMenus')) {
            $this->assertFalse($this->menu->fresh()->themeFooterMenus()->exists());
        }

        $this->assertFalse(
            Activity::where('subject_type', Menu::class)->where('subject_id', $this->menu->id)->exists()
        );
    }

    public function test_it_handles_missing_menu_gracefully()
    {
        (new CleanupMenuRelationsJob(999999))->handle();

        $this->assertTrue(true);
    }
}
