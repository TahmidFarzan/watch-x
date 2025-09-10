<?php
namespace App\Contracts\Service;

use App\Models\User;
use App\Models\UploadCategory;
use Illuminate\Http\Request;

interface SearchServiceContract
{
    // System static methods
    public function genders(Request $request): array;
    public function perPages(Request $request): array;
    public function religions(Request $request): array;
    public function mediaRoles(Request $request): array;
    public function maritalStatuses(Request $request): array;
    public function activityLogEvents(Request $request): array;
    public function activityLogSubjectTypes(Request $request): array;
    public function appEnvironments(Request $request): array;
    public function sessionDrivers(Request $request): array;
    public function mailMailers(Request $request): array;
    public function mailEncryptions(Request $request): array;
    public function dateTimeDateFormats(Request $request): array;
    public function dateTimeTimeFormats(Request $request): array;
    public function mediaMediaLibraryMediaDisks(Request $request): array;
    public function logViewerDatetimeFormats(Request $request): array;

    // Non System model methods
    public function users(Request $request): array;
    public function medias(Request $request): array;
    public function uploadCategories(Request $request): array;
    public function uploads(Request $request): array;

    public function mediaModels(Request $request): array;
    public function mediaCollections(Request $request): array;

    public function uploadTypes(Request $request): array;
    public function uploadCategoryTree(Request $request): array;

    //
    public function mediaModel($model, $slugOrId);

    public function user($slugOrId): User;
    public function uploadCategory($slugOrId): UploadCategory;
}
