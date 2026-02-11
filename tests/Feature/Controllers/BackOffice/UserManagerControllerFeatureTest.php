<?php
namespace Tests\Feature\Controllers\BackOffice;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\InteractsWithFeatureTestCase;
use Tests\TestCase;

class UserManagerControllerFeatureTest extends TestCase
{
    use RefreshDatabase, InteractsWithFeatureTestCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    public function test_user_manager_dashboard_loads()
    {
        $this->get(route('back-office.user-manager.index'))
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page->component('back-office/user-manager/Index')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Users
    |--------------------------------------------------------------------------
    */

    public function test_user_manager_user_actions()
    {
        $user = $this->factoryCreateUsers(1)->first();

        // index
        $this->get(route('back-office.user-manager.users.index'))
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page->component('back-office/user-manager/users/Index')
            );

        // create
        $this->get(route('back-office.user-manager.users.create'))
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page->component('back-office/user-manager/users/Create')
            );

        // details
        $this->get(route('back-office.user-manager.users.details', ['slug' => $user->slug]))
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page->component('back-office/user-manager/users/Details')
            );

        // edit
        $this->get(route('back-office.user-manager.users.edit', ['slug' => $user->slug]))
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page->component('back-office/user-manager/users/Create')
            );

        // save
        $this->post(
            route('back-office.user-manager.users.save'),
            $this->userPayload()
        )->assertRedirect(route('back-office.user-manager.users.index'));

        $createdUser = User::where('email', 'feature.user@example.com')->first();

        // update
        $this->patch(
            route('back-office.user-manager.users.update', ['slug' => $createdUser->slug]),
            $this->userPayload(['name' => 'Updated User'])
        )->assertRedirect(route('back-office.user-manager.users.index'));

        // inactive (soft delete / deactivate)
        $this->patch(route('back-office.user-manager.users.inactive', ['slug' => $createdUser->slug]))
            ->assertRedirect(route('back-office.user-manager.users.index'));

        // active (restore)
        $this->patch(route('back-office.user-manager.users.active', ['slug' => $createdUser->slug]))
            ->assertRedirect(route('back-office.user-manager.users.index'));

        // delete (force or soft depending on service)
        $this->delete(route('back-office.user-manager.users.delete', ['slug' => $createdUser->slug]))
            ->assertRedirect(route('back-office.user-manager.users.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Factory Helpers
    |--------------------------------------------------------------------------
    */

    private function factoryCreateUsers(int $count = 5)
    {
        return User::factory()->count($count)->create();
    }

    /*
    |--------------------------------------------------------------------------
    | Payload Builders (Request-Correct)
    |--------------------------------------------------------------------------
    */

    private function userPayload(array $override = []): array
    {
        return array_merge([
            'name'                  => 'Feature User',
            'email'                 => 'feature.user@example.com',
            'password'              => 'password',
            'password_confirmation' => 'password',
            'change_password'       => false,
            "set_as_verify_email"   => false,

            "gender"                => "Male",
            "religion"              => "Islam",
            "marital_status"        => "Single",
        ], $override);
    }
}
