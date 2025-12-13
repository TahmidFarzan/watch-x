<?php

namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    protected SearchService $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
        $this->middleware(['auth', 'verified'])->only(['user']);
    }

    public function genders(Request $request)
    {
        $response = $this->searchService->genders($request);

        return response()->json($response);
    }

    public function perPages(Request $request)
    {
        $response = $this->searchService->perPages($request);

        return response()->json($response);
    }

    public function religions(Request $request)
    {
        $response = $this->searchService->religions($request);

        return response()->json($response);
    }

    public function maritalStatuses(Request $request)
    {
        $response = $this->searchService->maritalStatuses($request);

        return response()->json($response);
    }

    public function activityLogEvents(Request $request)
    {
        $response = $this->searchService->activityLogEvents($request);

        return response()->json($response);
    }

    public function activityLogSubjectTypes(Request $request)
    {
        $response = $this->searchService->activityLogSubjectTypes($request);

        return response()->json($response);
    }

    public function menuModels(Request $request)
    {
        return response()->json($this->searchService->menuModels($request));
    }

        public function recordStatuses(Request $request)
    {
        return response()->json($this->searchService->recordStatuses($request));
    }

    public function users(Request $request)
    {
        $response = $this->searchService->users($request);

        return response()->json($response);
    }

    public function uploadCategories(Request $request)
    {
        $response = $this->searchService->uploadCategories($request);

        return response()->json($response);
    }

    public function uploadTags(Request $request)
    {
        $response = $this->searchService->uploadTags($request);

        return response()->json($response);
    }

    public function uploadDownloadResolutions(Request $request)
    {
        $response = $this->searchService->uploadDownloadResolutions($request);

        return response()->json($response);
    }

    public function uploads(Request $request)
    {
        $response = $this->searchService->uploads($request);

        return response()->json($response);
    }

    public function uploadCategory(string|int $slugOrId)
    {
        $record = $this->searchService->uploadCategory($slugOrId);

        return response()->json($record);
    }

    public function uploadDownloadResolution(string|int $slugOrId)
    {
        $record = $this->searchService->uploadDownloadResolution($slugOrId);

        return response()->json($record);
    }

    public function uploadCategoryTree(Request $request)
    {
        $response = $this->searchService->uploadCategoryTree($request);

        return response()->json($response);
    }

    public function user(string|int $slugOrId)
    {
        $record = $this->searchService->user($slugOrId);

        return response()->json($record);
    }

    public function menuItemTree(Request $request)
    {
        return response()->json($this->searchService->menuItemTree($request));
    }
}
