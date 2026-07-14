<?php

namespace App\Http\Controllers;

use App\Services\SitemapService;
use Illuminate\Http\Response;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    private SitemapService $sitemapService;

    public function __construct(SitemapService $sitemapService)
    {
        $this->sitemapService = $sitemapService;
    }

    public function index(Request $request): Response
    {
        $pages = $this->sitemapService->getPages($request);

        return response()->view('sitemaps.index', compact('pages'));
    }

    public function uploadCategories(Request $request): Response
    {
        if ($request->filled('page')) {
            $records = $this->sitemapService->getUploadCategories($request);

            return response()->view('sitemaps.attributes', compact('records'));
        }

        $routeUrl = route('sitemaps.upload-categories');
        $lastPage = $this->sitemapService->getUploadCategoriesLastPageNo();

        return response()->view('sitemaps.paginable-index', compact('lastPage', 'routeUrl'));
    }

    public function uploadTags(Request $request): Response
    {
        if ($request->filled('page')) {
            $records = $this->sitemapService->getUploadTags($request);

            return response()->view('sitemaps.attributes', compact('records'));
        }

        $routeUrl = route('sitemaps.upload-tags');
        $lastPage = $this->sitemapService->getUploadTagsLastPageNo();

        return response()->view('sitemaps.paginable-index', compact('lastPage', 'routeUrl'));
    }

    public function uploads(Request $request): Response
    {
        if ($request->input()) {
            $records = $this->sitemapService->getUploads($request);

            return response()->view('sitemaps.uploads', compact('records'));
        }

        $routeUrl = route('sitemaps.uploads');
        $lastPage = $this->sitemapService->getUploadsLastPageNo();

        return response()->view('sitemaps.paginable-index', compact('lastPage', 'routeUrl'));
    }

    public function latestUploads(): Response
    {
        $records = $this->sitemapService->latestUploads();

        return response()->view('sitemaps.uploads', compact('records'));
    }
}
