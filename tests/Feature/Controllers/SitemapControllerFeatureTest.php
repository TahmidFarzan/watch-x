<?php

namespace Tests\Feature\Controllers;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\InteractsWithFeatureTestCase;
use Tests\TestCase;

class SitemapControllerFeatureTest extends TestCase
{
    use RefreshDatabase, InteractsWithFeatureTestCase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    /*
    |--------------------------------------------------------------------------
    | Sitemap index
    |--------------------------------------------------------------------------
    */

    public function test_sitemap_index()
    {
        $this->get(route('sitemaps.index'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    /*
    |--------------------------------------------------------------------------
    | Upload Categories
    |--------------------------------------------------------------------------
    */

    public function test_upload_categories_index()
    {
        $this->get(route('sitemaps.upload-categories'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function test_upload_categories_with_page()
    {
        $this->get(route('sitemaps.upload-categories', ['page' => 1]))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    /*
    |--------------------------------------------------------------------------
    | Upload Tags
    |--------------------------------------------------------------------------
    */

    public function test_upload_tags_index()
    {
        $this->get(route('sitemaps.upload-tags'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function test_upload_tags_with_page()
    {
        $this->get(route('sitemaps.upload-tags', ['page' => 1]))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    /*
    |--------------------------------------------------------------------------
    | Uploads
    |--------------------------------------------------------------------------
    */

    public function test_uploads_index()
    {
        $this->get(route('sitemaps.uploads'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function test_uploads_with_page()
    {
        $this->get(route('sitemaps.uploads', ['page' => 1]))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    /*
    |--------------------------------------------------------------------------
    | Latest uploads
    |--------------------------------------------------------------------------
    */

    public function test_latest_uploads()
    {
        $this->get(route('sitemaps.latest-uploads'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }
}
