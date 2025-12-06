<?php

namespace App\Http\Controllers;

use App\Services\FeedsService;

class FeedsController extends Controller
{
    protected FeedsService $feeds;

    public function __construct(FeedsService $feedsService)
    {
        $this->feeds = $feedsService;
    }

    public function uploadCategoryUploads(string $feedType, string $slug)
    {
        if (!in_array($feedType, ['rss', 'atom'])) {
            abort(404);
        }

        $contentType = $this->feeds->viewContentType($feedType);

        $category = $this->feeds->category($slug);
        $uploads = $category->uploads ?? [];

        return response()
            ->view('feeds.upload-category-uploads', compact('uploads', 'category','feedType'))
            ->header('Content-Type', $contentType);
    }


    public function latestUploads(string $feedType)
    {
        if (!in_array($feedType, ['rss', 'atom'])) {
            abort(404);
        }

        $uploads = $this->feeds->latest();
        $contentType = $this->feeds->viewContentType($feedType);

        return response()
            ->view('feeds.latest-uploads', compact('uploads', 'feedType'))
            ->header('Content-Type', $contentType);
    }

    public function uploads(string $feedType)
    {
        if (!in_array($feedType, ['rss', 'atom'])) {
            abort(404);
        }

        $uploads = $this->feeds->uploads();
        $contentType = $this->feeds->viewContentType($feedType);

        return response()
            ->view('feeds.latest-uploads', compact('uploads', 'feedType'))
            ->header('Content-Type', $contentType);
    }
}
