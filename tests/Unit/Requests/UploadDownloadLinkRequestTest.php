<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\UploadDownloadLinkRequest;
use App\Models\UploadDownloadResolution;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class UploadDownloadLinkRequestTest extends TestCase
{
    use DatabaseMigrations;

    protected User $administrator;
    protected UploadDownloadResolution $uploadDownloadResolution;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->uploadDownloadResolution = UploadDownloadResolution::factory()->create();
    }

    /* -------------------------------------------------
    | REQUEST DATA BUILDER
    |-------------------------------------------------*/

    protected function requestData(array $override = []): array
    {
        return array_merge([
            'name'                          => 'Google Drive',
            'url'                           => 'https://example.com/file.zip',
            'upload_download_resolution_id' => $this->uploadDownloadResolution->id,
        ], $override);
    }

    /* -------------------------------------------------
    | REQUEST RUNNER
    |-------------------------------------------------*/

    protected function validateRequest(array $data): void
    {
        $request = UploadDownloadLinkRequest::create(
            '/upload-download-links',
            'POST',
            $data
        );

        $request->setContainer(app());
        $request->setRedirector(app('redirect'));
        $request->setUserResolver(fn () => $this->administrator);

        $request->validateResolved();
    }

    /* -------------------------------------------------
    | NAME
    |-------------------------------------------------*/

    public function test_validation_fails_when_name_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['name' => null])
        );
    }

    public function test_validation_fails_when_name_not_string(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['name' => 123])
        );
    }

    public function test_validation_fails_when_name_too_long(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['name' => str_repeat('a', 256)])
        );
    }

    /* -------------------------------------------------
    | URL
    |-------------------------------------------------*/

    public function test_validation_fails_when_url_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['url' => null])
        );
    }

    public function test_validation_fails_when_url_not_valid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['url' => 'not-a-url'])
        );
    }

    /* -------------------------------------------------
    | RESOLUTION
    |-------------------------------------------------*/

    public function test_validation_fails_when_resolution_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['upload_download_resolution_id' => null])
        );
    }

    public function test_validation_fails_when_resolution_not_found(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['upload_download_resolution_id' => 999999])
        );
    }

    /* -------------------------------------------------
    | VALID CASE
    |-------------------------------------------------*/

    public function test_validation_passes_with_valid_data(): void
    {
        $this->validateRequest(
            $this->requestData()
        );

        $this->assertTrue(true);
    }
}
