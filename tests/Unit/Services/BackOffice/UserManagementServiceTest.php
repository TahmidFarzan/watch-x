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

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_creates_new_user_instance(): void
    {
        $user = $this->userManagementService->new();

        $this->assertInstanceOf(User::class, $user);
    }

    public function test_finds_user_by_slug(): void
    {
        $user = $this->createUser();

        $found = $this->userManagementService->findBySlug($user->slug);

        $this->assertSame($user->id, $found->id);
    }

    public function test_finds_trashed_user_by_slug(): void
    {
        $user = $this->createUser();
        $user->delete();

        $found = $this->userManagementService->findTrashedBySlug($user->slug);

        $this->assertSame($user->id, $found->id);

        $this->assertSoftDeleted($user->getTable(), [
            'id' => $user->id,
        ]);
    }

    public function test_finds_user_with_trashed_by_slug(): void
    {
        $user = $this->createUser();
        $user->delete();

        $found = $this->userManagementService->findWithTrashedBySlug($user->slug);

        $this->assertSame($user->id, $found->id);
    }

    public function test_loads_user_relations(): void
    {
        $user = $this->createUser();

        $loaded = $this->userManagementService
            ->loadRelations($user);

        $this->assertTrue($loaded->relationLoaded('createdBy'));
        $this->assertTrue($loaded->relationLoaded('activities'));
    }

    public function test_search_users(): void
    {
        $this->createUsers(3);

        $request = new Request(['per_page' => 10]);

        $result = $this->userManagementService
            ->search($request);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_creates_user_successfully(): void
    {
        $request = UserRequest::create('/', 'POST', [
            'name'     => 'Test User',
            'email'    => 'testuser@example.com',
            'password' => 'password123',
            'mobile'   => '01700000000',
            'gender'   => 'Male',
        ]);

        $user = new User();

        $result = $this->userManagementService->save($request, $user);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($user->getTable(), [
            'email'         => 'testuser@example.com',
            'created_by_id' => $this->administrator->id,
        ]);

        $this->assertTrue(
            Hash::check(
                'password123',
                User::where('email', 'testuser@example.com')->first()->password
            )
        );
    }

    public function test_updates_user_successfully(): void
    {
        $user = $this->createUser([
            'name' => 'Old Name',
        ]);

        $request = UserRequest::create('/', 'POST', [
            'name'     => 'New Name',
            'email'    => $user->email,
            'password' => 'newpassword',
        ]);

        $result = $this->userManagementService->save($request, $user);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($user->getTable(), [
            'id'   => $user->id,
            'name' => 'New Name',
        ]);
    }

    public function test_deactivates_user_successfully(): void
    {
        $user = $this->createUser();

        $result = $this->userManagementService->deactivate($user);

        $this->assertSame('success', $result['status']);

        $this->assertSoftDeleted($user->getTable(), [
            'id' => $user->id,
        ]);
    }

    public function test_activates_user_successfully(): void
    {
        $user = $this->createUser();
        $user->delete();

        $result = $this->userManagementService->activate($user);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($user->getTable(), [
            'id'         => $user->id,
            'deleted_at' => null,
        ]);
    }

    public function test_deletes_user_permanently(): void
    {
        $user = $this->createUser();

        $result = $this->userManagementService->delete($user);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseMissing($user->getTable(), [
            'id' => $user->id,
        ]);
    }

    /* -------------------------------------------------
    | HELPERS
    |-------------------------------------------------*/

    private function createUser(array $attributes = []): User
    {
        return User::factory()->create($attributes);
    }

    private function createUsers(int $count = 3, array $attributes = []): void
    {
        User::factory()
            ->count($count)
            ->create($attributes);
    }
}
