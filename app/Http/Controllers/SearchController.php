<?php
namespace App\Http\Controllers;

use App\Contracts\Service\SearchServiceContract;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    protected SearchServiceContract $searchService;

    public function __construct(SearchServiceContract $searchService)
    {
        $this->searchService = $searchService;
        $this->middleware(['auth', 'verified'])->only(['user']);
    }

    // ─────────────────────────────────────────────
    // Static System Options
    // ─────────────────────────────────────────────

    public function genders(Request $request)
    {
        $records = $this->searchService->genders($request);
        return response()->json($records);
    }

    public function perPages(Request $request)
    {
        $records = $this->searchService->perPages($request);
        return response()->json($records);
    }

    public function religions(Request $request)
    {
        $records = $this->searchService->religions($request);
        return response()->json($records);
    }

    public function maritalStatuses(Request $request)
    {
        $records = $this->searchService->maritalStatuses($request);
        return response()->json($records);
    }

    public function activityLogEvents(Request $request)
    {
        $records = $this->searchService->activityLogEvents($request);
        return response()->json($records);
    }

    public function activityLogSubjectTypes(Request $request)
    {
        $records = $this->searchService->activityLogSubjectTypes($request);
        return response()->json($records);
    }

    public function mediaRoles(Request $request)
    {
        $records = $this->searchService->mediaRoles($request);
        return response()->json($records);
    }

    public function appEnvironments(Request $request)
    {
        $records = $this->searchService->appEnvironments($request);
        return response()->json($records);
    }

    public function sessionDrivers(Request $request)
    {
        $records = $this->searchService->sessionDrivers($request);
        return response()->json($records);
    }

    public function mailMailers(Request $request)
    {
        $records = $this->searchService->mailMailers($request);
        return response()->json($records);
    }

    public function mailEncryptions(Request $request)
    {
        $records = $this->searchService->mailEncryptions($request);
        return response()->json($records);
    }

    public function dateTimeDateFormats(Request $request)
    {
        $records = $this->searchService->dateTimeDateFormats($request);
        return response()->json($records);
    }

    public function dateTimeTimeFormats(Request $request)
    {
        $records = $this->searchService->dateTimeTimeFormats($request);
        return response()->json($records);
    }

    public function mediaMediaLibraryMediaDisks(Request $request)
    {
        $records = $this->searchService->mediaMediaLibraryMediaDisks($request);
        return response()->json($records);
    }

    public function logViewerDatetimeFormats(Request $request)
    {
        $records = $this->searchService->logViewerDatetimeFormats($request);
        return response()->json($records);
    }

    // ─────────────────────────────────────────────
    // Dynamic Models
    // ─────────────────────────────────────────────

    public function users(Request $request)
    {
        $records = $this->searchService->users($request);
        return response()->json($records);
    }

    public function medias(Request $request)
    {
        $records = $this->searchService->medias($request);
        return response()->json($records);
    }

    public function uploadCategories(Request $request)
    {
        $records = $this->searchService->uploadCategories($request);
        return response()->json($records);
    }

    public function uploads(Request $request)
    {
        $records = $this->searchService->uploads($request);
        return response()->json($records);
    }

    public function mediaModels(Request $request)
    {
        $records = $this->searchService->mediaModels($request);
        return response()->json($records);
    }

    public function mediaCollections(Request $request)
    {
        $records = $this->searchService->mediaCollections($request);
        return response()->json($records);
    }

    public function uploadTypes(Request $request)
    {
        $records = $this->searchService->uploadTypes($request);
        return response()->json($records);
    }

    public function uploadCategoryTree(Request $request)
    {
        $records = $this->searchService->uploadCategoryTree($request);
        return response()->json($records);
    }

    //
    public function mediaModel($model, $slugOrId)
    {
        $record = $this->searchService->mediaModel($model, $slugOrId);
        return response()->json($record);
    }

    public function uploadCategory($slugOrId)
    {
        $record = $this->searchService->uploadCategory($slugOrId);
        return response()->json($record);
    }

    public function user($slugOrId)
    {
        $record = $this->searchService->user($slugOrId);
        return response()->json($record);
    }
}
