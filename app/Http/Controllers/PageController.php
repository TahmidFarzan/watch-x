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
        if ($request->query()) {
            return $this->pageService->uploads($request, true, true);
        }
        return Inertia::render('Home');
    }

    public function search(Request $request)
    {
        $uploads = $this->pageService->uploads($request, false, false);

        return Inertia::render('Search', [
            'uploads' => $uploads,
        ]);
    }

    public function uploadCategoryUploadsIndex(Request $request, $slugTree)
    {
        $uploadCategory = $this->pageService->uploadCategory($slugTree);
        $uploadCategory = $this->pageService->uploadCategoryLoadRelations($uploadCategory);
        $uploads        = $this->pageService->uploadCategoryUploads($request, $uploadCategory);

        return Inertia::render('UploadCategoryUploads', [
            'uploadCategory' => $uploadCategory,
            'uploads'        => $uploads,
        ]);
    }

    public function uploadTagUploadsIndex(Request $request, string $slug)
    {
        $uploadTag = $this->pageService->uploadTag($slug);
        $uploadTag = $this->pageService->uploadTagLoadRelations($uploadTag);
        $uploads   = $this->pageService->uploadTagUploads($request, $uploadTag);

        return Inertia::render('UploadTagUploads', [
            'uploadTag' => $uploadTag,
            'uploads'   => $uploads,
        ]);
    }

    public function upload(string $slug)
    {
        $upload = $this->pageService->upload($slug);
        $upload = $this->pageService->uploadLoadRelations($upload);

        $this->pageService->uploadHitCounterCalculate($upload);

        return Inertia::render('Upload', [
            'upload' => $upload,
        ]);
    }
}
