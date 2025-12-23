<?php

namespace Tests\Unit\Concerns;

use App\Models\User;

trait InteractsWithUnitTestCase
{
    protected function actingAsAdmin()
    {
        $user = User::factory()->create([
            'name'             => 'Testcase Test Administrator',
            'email'            => 'testcase.admin@gmail.com',
            'is_administrator' => true,
            'is_default'       => false,
            'email_verified_at' => now(),
        ]);

        return $this->actingAs($user);
    }
}
