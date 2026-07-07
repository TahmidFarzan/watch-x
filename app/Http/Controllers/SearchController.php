<?php
namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    protected SearchService $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
        $this->middleware(['auth', 'verified'])->only(['user']);
    }

    public function genders(Request $request): JsonResponse
    {
        return response()->json($this->searchService->genders($request));
    }

    public function perPages(Request $request): JsonResponse
    {
        return response()->json($this->searchService->perPages($request));
    }

    public function religions(Request $request): JsonResponse
    {
        return response()->json($this->searchService->religions($request));
    }

    public function maritalStatuses(Request $request): JsonResponse
    {
        return response()->json($this->searchService->maritalStatuses($request));
    }

    public function activityLogEvents(Request $request): JsonResponse
    {
        return response()->json($this->searchService->activityLogEvents($request));
    }

    public function activityLogSubjectTypes(Request $request): JsonResponse
    {
        return response()->json($this->searchService->activityLogSubjectTypes($request));
    }

    public function menuTypes(Request $request): JsonResponse
    {
        return response()->json($this->searchService->menuTypes($request));
    }

    public function menuItemModels(Request $request): JsonResponse
    {
        return response()->json($this->searchService->menuItemModels($request));
    }

    public function googleAdsenceTypes(Request $request): JsonResponse
    {
        return response()->json(
            $this->searchService->googleAdsenceTypes($request)
        );
    }

    public function googleAdsencePositions(Request $request): JsonResponse
    {
        return response()->json(
            $this->searchService->googleAdsencePositions($request)
        );
    }

    public function userPermissions(Request $request): JsonResponse
    {
        return response()->json(
            $this->searchService->userPermissions($request)
        );
    }

    public function userPermissionsByGroup(Request $request): JsonResponse
    {
        return response()->json(
            $this->searchService->userPermissionsByGroup($request)
        );
    }

    public function users(Request $request): JsonResponse
    {
        return response()->json($this->searchService->users($request));
    }

    public function uploadCategories(Request $request): JsonResponse
    {
        return response()->json($this->searchService->uploadCategories($request));
    }

    public function uploadTags(Request $request): JsonResponse
    {
        return response()->json($this->searchService->uploadTags($request));
    }

    public function uploadDownloadResolutions(Request $request): JsonResponse
    {
        return response()->json($this->searchService->uploadDownloadResolutions($request));
    }

    public function uploads(Request $request): JsonResponse
    {
        return response()->json($this->searchService->uploads($request));
    }

    public function uploadCategoryTree(Request $request): JsonResponse
    {
        return response()->json($this->searchService->uploadCategoryTree($request));
    }

    public function menuItemTree(Request $request): JsonResponse
    {
        return response()->json($this->searchService->menuItemTree($request));
    }

    public function pageTree(Request $request): JsonResponse
    {
        return response()->json($this->searchService->pageTree($request));
    }

    public function uploadCategory(string | int $slugOrId): JsonResponse
    {
        return response()->json($this->searchService->uploadCategory($slugOrId));
    }

    public function uploadDownloadResolution(string | int $slugOrId): JsonResponse
    {
        return response()->json($this->searchService->uploadDownloadResolution($slugOrId));
    }

    public function user(string | int $slugOrId): JsonResponse
    {
        return response()->json($this->searchService->user($slugOrId));
    }

    public function userPermission(string | int $slugOrId): JsonResponse
    {
        return response()->json(
            $this->searchService->userPermission($slugOrId)
        );
    }

    public function menuType(string | int $slugOrId): JsonResponse
    {
        return response()->json($this->searchService->menuType($slugOrId));
    }

}
