<?php

namespace App\Http\Controllers;

use App\Services\PageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    private PageService $pageService;

    public function __construct(PageService $pageService)
    {
        $this->pageService = $pageService;
    }

    public function home(Request $request): Response
    {
        $page = $this->pageService->homePage();

        $latestAddedUploads = $this->pageService->homeLatestAddedUploads();
        $popularUploads = $this->pageService->homePopularUploads();
        $trendingUploads = $this->pageService->homeTrendingUploads();
        $latestReleaseUploads = $this->pageService->homeLatestReleaseUploads();
        $allUploads = $this->pageService->homeAllUploads($request);

        return Inertia::render('Home', [
            'page' => $page,
            'popularUploads' => $popularUploads,
            'latestAddedUploads' => $latestAddedUploads,
            'trendingUploads' => $trendingUploads,
            'latestReleaseUploads' => $latestReleaseUploads,
            'allUploads' => $allUploads,
        ]);
    }

    public function homeAllUploads(Request $request): JsonResponse
    {
        return response()->json($this->pageService->homeAllUploads($request));
    }

    public function search(Request $request): Response
    {
        $page = $this->pageService->searchPage();

        $uploads = $this->pageService->uploads($request, false);

        return Inertia::render('Search', [
            'page'    => $page,
            'uploads' => $uploads,
        ]);
    }

    public function latest(Request $request): Response
    {
        $page = $this->pageService->latestPage();

        $uploads = $this->pageService->uploads($request, false);

        return Inertia::render('Latest', [
            'page'    => $page,
            'uploads' => $uploads,
        ]);
    }

    public function page(string $slugTree): Response
    {
        $page = $this->pageService->page($slugTree);

        return Inertia::render('Page', [
            'page' => $page,
        ]);
    }

    public function uploadCategoryUploadsIndex(Request $request, string $slugTree): Response
    {
        $uploadCategory = $this->pageService->uploadCategory($slugTree);

        $uploads = $this->pageService->uploadCategoryUploads($request, $uploadCategory);

        return Inertia::render('UploadCategoryUploads', [
            'uploadCategory' => $uploadCategory,
            'uploads'        => $uploads,
        ]);
    }

    public function uploadTagUploadsIndex(Request $request, string $slug): Response
    {
        $uploadTag = $this->pageService->uploadTag($slug);
        $uploads   = $this->pageService->uploadTagUploads($request, $uploadTag);

        return Inertia::render('UploadTagUploads', [
            'uploadTag' => $uploadTag,
            'uploads'   => $uploads,
        ]);
    }

    public function upload(string $uploadCategorySlugTree, string $slug): Response
    {
        $upload = $this->pageService->upload($slug);

        $this->pageService->uploadHitCounterCalculate($upload);

        return Inertia::render('Upload', [
            'upload' => $upload,
        ]);
    }
}
