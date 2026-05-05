<?php
namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    protected SearchService $searchService;

    private int $longCacheLimitSecond         = 3600;
    private int $frequentlyCacheLimitInSecond = 60;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
        $this->middleware(['auth', 'verified'])->only(['user']);
    }

    private function jsonResponse(mixed $data, int $seconds): JsonResponse
    {
        return response()
            ->json($data)
            ->header('Cache-Control', 'public, max-age=' . $seconds);
    }

    public function genders(Request $request): JsonResponse
    {
        return $this->jsonResponse($this->searchService->genders($request), $this->longCacheLimitSecond);
    }

    public function perPages(Request $request)
    {
        return $this->jsonResponse($this->searchService->perPages($request), $this->longCacheLimitSecond);
    }

    public function religions(Request $request)
    {
        return $this->jsonResponse($this->searchService->religions($request), $this->longCacheLimitSecond);
    }

    public function maritalStatuses(Request $request)
    {
        return $this->jsonResponse($this->searchService->maritalStatuses($request), $this->longCacheLimitSecond);
    }

    public function activityLogEvents(Request $request)
    {
        return $this->jsonResponse($this->searchService->activityLogEvents($request), $this->longCacheLimitSecond);
    }

    public function activityLogSubjectTypes(Request $request)
    {
        return $this->jsonResponse($this->searchService->activityLogSubjectTypes($request), $this->longCacheLimitSecond);
    }

    public function menuModels(Request $request)
    {
        return $this->jsonResponse($this->searchService->menuModels($request), $this->longCacheLimitSecond);
    }

    public function recordStatuses(Request $request)
    {
        return $this->jsonResponse($this->searchService->recordStatuses($request), $this->longCacheLimitSecond);
    }

    public function users(Request $request)
    {
        return $this->jsonResponse($this->searchService->users($request), $this->frequentlyCacheLimitInSecond);
    }

    public function uploadCategories(Request $request)
    {
        return $this->jsonResponse($this->searchService->uploadCategories($request), $this->frequentlyCacheLimitInSecond);
    }

    public function uploadTags(Request $request)
    {
        return $this->jsonResponse($this->searchService->uploadTags($request), $this->frequentlyCacheLimitInSecond);
    }

    public function uploadDownloadResolutions(Request $request)
    {
        return $this->jsonResponse($this->searchService->uploadDownloadResolutions($request), $this->frequentlyCacheLimitInSecond);
    }

    public function uploads(Request $request)
    {
        return $this->jsonResponse($this->searchService->uploads($request), $this->frequentlyCacheLimitInSecond);
    }

    public function uploadCategoryTree(Request $request)
    {
        return $this->jsonResponse($this->searchService->uploadCategoryTree($request), $this->frequentlyCacheLimitInSecond);
    }

    public function menuItemTree(Request $request)
    {
        return $this->jsonResponse($this->searchService->menuItemTree($request), $this->frequentlyCacheLimitInSecond);
    }

    public function uploadCategory(string | int $slugOrId)
    {
        return $this->jsonResponse($this->searchService->uploadCategory($slugOrId), $this->frequentlyCacheLimitInSecond);
    }

    public function uploadDownloadResolution(string | int $slugOrId)
    {
        return $this->jsonResponse($this->searchService->uploadDownloadResolution($slugOrId), $this->frequentlyCacheLimitInSecond);
    }

    public function user(string | int $slugOrId)
    {
        return $this->jsonResponse($this->searchService->user($slugOrId), $this->frequentlyCacheLimitInSecond);
    }

}
