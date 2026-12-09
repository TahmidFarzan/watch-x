<?php

namespace Tests\Feature\Controllers;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\InteractsWithFeatureTestCase;
use Tests\TestCase;

class SiteControllerFeatureTest extends TestCase
{
    use RefreshDatabase, InteractsWithFeatureTestCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | Site
    |--------------------------------------------------------------------------
    */

    public function test_theme()
    {
        $this->getJson(route('site.themes'))
            ->assertOk();
    }
}
