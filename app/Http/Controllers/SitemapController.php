<?php
namespace App\Http\Controllers;

use App\Services\SitemapService;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    protected SitemapService $sitemapService;

    public function __construct(SitemapService $sitemapService)
    {
        $this->sitemapService = $sitemapService;
    }

    public function index()
    {
        return response()->view('sitemaps.index')
            ->header('Content-Type', 'application/xml');
    }

    public function uploadCategories(Request $request)
    {
        if ($request->filled('page')) {
            $records = $this->sitemapService->getUploadCategories($request);
            return response()->view('sitemaps.attributes', compact('records'))
                ->header('Content-Type', 'application/xml');
        }

        $routeFor = 'UploadCategory';
        $lastPage = $this->sitemapService->getUploadCategoriesLastPageNo();

        return response()->view('sitemaps.paginable-index', compact('lastPage', 'routeFor'))
            ->header('Content-Type', 'application/xml');
    }

    public function uploadTags(Request $request)
    {
        if ($request->filled('page')) {
            $records = $this->sitemapService->getUploadTags($request);
            return response()->view('sitemaps.attributes', compact('records'))
                ->header('Content-Type', 'application/xml');
        }

        $routeFor = 'UploadTag';
        $lastPage = $this->sitemapService->getUploadTagsLastPageNo();

        return response()->view('sitemaps.paginable-index', compact('lastPage', 'routeFor'))
            ->header('Content-Type', 'application/xml');
    }

    public function uploads(Request $request)
    {
        if ($request->input()) {
            $records = $this->sitemapService->getUploads($request);
            return response()->view('sitemaps.uploads', compact('records'))
                ->header('Content-Type', 'application/xml');
        }

        $routeFor = 'Upload';
        $lastPage = $this->sitemapService->getUploadsLastPageNo();

        return response()->view('sitemaps.paginable-index', compact('lastPage', 'routeFor'))
            ->header('Content-Type', 'application/xml');
    }

    public function latestUploads()
    {
        $records = $this->sitemapService->latestUploads();

        return response()->view('sitemaps.uploads', compact('records'))
            ->header('Content-Type', 'application/xml');
    }
}
