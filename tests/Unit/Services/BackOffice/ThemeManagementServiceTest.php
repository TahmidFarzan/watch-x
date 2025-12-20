<?php

namespace Tests\Unit\Services\BackOffice;

use App\Models\Theme;
use App\Models\User;
use App\Services\BackOffice\ThemeManagementService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use App\Http\Requests\ThemeRequest;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class ThemeManagementServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected ThemeManagementService $themeManagementService;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->themeManagementService = app(ThemeManagementService::class);

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);
    }

    public function test_creates_new_theme_instance(): void
    {
        $theme = $this->themeManagementService->new();

        $this->assertInstanceOf(Theme::class, $theme);
    }

    public function test_finds_theme_by_slug(): void
    {
        $theme = Theme::factory()->create();

        $found = $this->themeManagementService->findBySlug($theme->slug);

        $this->assertEquals($theme->id, $found->id);
    }

    public function test_loads_theme_relations(): void
    {
        $theme = Theme::factory()->create();

        $loaded = $this->themeManagementService->loadRelations($theme);

        $this->assertTrue($loaded->relationLoaded('createdBy'));
        $this->assertTrue($loaded->relationLoaded('topbarMenu'));
        $this->assertTrue($loaded->relationLoaded('headerMenu'));
        $this->assertTrue($loaded->relationLoaded('footerMenu'));
        $this->assertTrue($loaded->relationLoaded('activities'));
    }

    public function test_search_themes(): void
    {
        Theme::factory()->count(3)->create();

        $request = new Request(['per_page' => 10]);

        $result = $this->themeManagementService->search($request);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_creates_theme_successfully(): void
    {
        $request = ThemeRequest::create('/', 'POST', [
            'name' => 'Test Theme',
            'is_active' => true,
        ]);

        $theme = new Theme();

        $result = $this->themeManagementService->save($request, $theme);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseHas('themes', [
            'name' => 'Test Theme',
            'created_by_id' => $this->administrator->id,
        ]);
    }

    public function test_updates_theme_successfully(): void
    {
        $theme = Theme::factory()->create([
            'name' => 'Old Theme',
        ]);

        $request = ThemeRequest::create('/', 'POST', [
            'name' => 'Updated Theme',
            'is_active' => false,
        ]);

        $result = $this->themeManagementService->save($request, $theme);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseHas('themes', [
            'id' => $theme->id,
            'name' => 'Updated Theme',
        ]);
    }

    public function test_activates_theme_and_deactivates_others(): void
    {
        $theme1 = Theme::factory()->create(['is_active' => true]);
        $theme2 = Theme::factory()->create(['is_active' => false]);

        $result = $this->themeManagementService->active($theme2);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseHas('themes', [
            'id' => $theme2->id,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('themes', [
            'id' => $theme1->id,
            'is_active' => false,
        ]);
    }

    public function test_cannot_inactivate_last_active_theme(): void
    {
        $theme = Theme::factory()->create(['is_active' => true]);

        $result = $this->themeManagementService->inactive($theme);

        $this->assertEquals('error', $result['status']);
    }

    public function test_inactivates_theme_successfully(): void
    {
        Theme::factory()->create(['is_active' => true]);

        $theme = Theme::factory()->create(['is_active' => true]);

        $result = $this->themeManagementService->inactive($theme);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseHas('themes', [
            'id' => $theme->id,
            'is_active' => false,
        ]);
    }

    public function test_cannot_delete_active_theme(): void
    {
        $theme = Theme::factory()->create(['is_active' => true]);

        $result = $this->themeManagementService->delete($theme);

        $this->assertEquals('error', $result['status']);
    }

    public function test_deletes_inactive_theme_successfully(): void
    {
        $theme = Theme::factory()->create(['is_active' => false]);

        $result = $this->themeManagementService->delete($theme);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseMissing('themes', [
            'id' => $theme->id,
        ]);
    }
}
