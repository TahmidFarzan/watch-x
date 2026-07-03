<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\PageService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PageController extends Controller
{
    protected PageService $pageService;

    public function __construct(PageService $pageService)
    {
        $this->pageService = $pageService;
    }

    public function home(Request $request)
    {
        $page = $this->pageService->homePage();

        $latestAddedUploads = $this->pageService->homeLatestAddedUploads();
        $popularUploads = $this->pageService->homePopularUploads();
        $trendingUploads = $this->pageService->homeLatestAddedUploads();
        $latestReleaseUploads = $this->pageService->homeLatestReleaseUploads();
        $allUploads = $this->pageService->homeAllUploads($request);
        
        return Inertia::render('Home', [
            "page" => $page,
            "popularUploads" => $popularUploads,
            "latestAddedUploads" => $latestAddedUploads,
            "trendingUploads" => $trendingUploads,
            "latestReleaseUploads" => $latestReleaseUploads,
            "allUploads" => $allUploads,
        ]);
    }

    public function homeAllUploads(Request $request)
    {
        return response()->json($this->pageService->homeAllUploads($request));
    }

    public function search(Request $request)
    {
        $page = $this->pageService->searchPage();

        $uploads = $this->pageService->uploads($request, false);

        return Inertia::render('Search', [
            'page'    => $page,
            'uploads' => $uploads,
        ]);
    }

    public function latest(Request $request)
    {
        $page = $this->pageService->latestPage();

        $uploads = $this->pageService->uploads($request, false);

        return Inertia::render('Latest', [
            'page'    => $page,
            'uploads' => $uploads,
        ]);
    }

    public function page(string $slugTree)
    {
        $page = $this->pageService->page($slugTree);

        return Inertia::render('Page', [
            "page" => $page,
        ]);
    }

    public function uploadCategoryUploadsIndex(Request $request, $slugTree)
    {
        $uploadCategory = $this->pageService->uploadCategory($slugTree);

        $uploads = $this->pageService->uploadCategoryUploads($request, $uploadCategory);

        return Inertia::render('UploadCategoryUploads', [
            'uploadCategory' => $uploadCategory,
            'uploads'        => $uploads,
        ]);
    }

    public function uploadTagUploadsIndex(Request $request, string $slug)
    {
        $uploadTag = $this->pageService->uploadTag($slug);
        $uploads   = $this->pageService->uploadTagUploads($request, $uploadTag);

        return Inertia::render('UploadTagUploads', [
            'uploadTag' => $uploadTag,
            'uploads'   => $uploads,
        ]);
    }

    public function upload(string $uploadCategorySlugTree, string $slug)
    {
        $upload = $this->pageService->upload($slug);

        $this->pageService->uploadHitCounterCalculate($upload);

        return Inertia::render('Upload', [
            'upload' => $upload,
        ]);
    }
}
