<?php

namespace Tests\Unit\Services\BackOffice;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\BackOffice\UserManagementService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class UserManagementServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected UserManagementService $userManagementService;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->userManagementService = app(UserManagementService::class);

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);
    }

    public function test_creates_new_user_instance(): void
    {
        $user = $this->userManagementService->new();

        $this->assertInstanceOf(User::class, $user);
    }

    public function test_finds_user_by_slug(): void
    {
        $user = User::factory()->create();

        $found = $this->userManagementService
            ->findBySlug($user->slug);

        $this->assertEquals($user->id, $found->id);
    }

    public function test_finds_trashed_user_by_slug(): void
    {
        $user = User::factory()->create();
        $user->delete();

        $found = $this->userManagementService->findTrashedBySlug($user->slug);

        $this->assertEquals($user->id, $found->id);
        $this->assertSoftDeleted('users', [
            'id' => $user->id,
        ]);
    }

    public function test_finds_user_with_trashed_by_slug(): void
    {
        $user = User::factory()->create();
        $user->delete();

        $found = $this->userManagementService->findWithTrashedBySlug($user->slug);

        $this->assertEquals($user->id, $found->id);
    }

    public function test_loads_user_relations(): void
    {
        $user = User::factory()->create();

        $loaded = $this->userManagementService->loadRelations($user);

        $this->assertTrue($loaded->relationLoaded('createdBy'));
        $this->assertTrue($loaded->relationLoaded('activities'));
    }

    public function test_search_users(): void
    {
        User::factory()->count(3)->create();

        $request = new Request(['per_page' => 10]);

        $result = $this->userManagementService
            ->search($request);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_creates_user_successfully(): void
    {
        $request = UserRequest::create('/', 'POST', [
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'password' => 'password123',
            'mobile' => '01700000000',
            'gender' => 'Male',
        ]);

        $user = new User();

        $result = $this->userManagementService->save($request, $user);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseHas('users', [
            'email' => 'testuser@example.com',
            'created_by_id' => $this->administrator->id,
        ]);

        $this->assertTrue(
            Hash::check('password123', User::where('email', 'testuser@example.com')->first()->password)
        );
    }

    public function test_updates_user_successfully(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
        ]);

        $request = UserRequest::create('/', 'POST', [
            'name' => 'New Name',
            'email' => $user->email,
            'password' => 'newpassword',
        ]);

        $result = $this->userManagementService->save($request, $user);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
        ]);
    }

    public function test_deactivates_user_successfully(): void
    {
        $user = User::factory()->create();

        $result = $this->userManagementService->deactivate($user);

        $this->assertEquals('success', $result['status']);

        $this->assertSoftDeleted('users', [
            'id' => $user->id,
        ]);
    }

    public function test_activates_user_successfully(): void
    {
        $user = User::factory()->create();
        $user->delete();

        $result = $this->userManagementService->activate($user);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'deleted_at' => null,
        ]);
    }

    public function test_deletes_user_permanently(): void
    {
        $user = User::factory()->create();

        $result = $this->userManagementService->delete($user);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }
}
