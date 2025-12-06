<?php

namespace App\Http\Controllers;

use App\Services\feedsService;

class FeedsController extends Controller
{
    protected feedsService $feedsService;

    public function __construct(feedsService $feedsService)
    {
        $this->feedsService = $feedsService;
    }

    public function uploadCategoryUploads(string $feedType, string $slug)
    {
        if (!in_array($feedType, ['rss', 'atom'])) {
            abort(404);
        }

        $contentType = $this->feedsService->viewContentType($feedType);

        $category = $this->feedsService->category($slug);
        $uploads = $category->uploads ?? [];

        return response()
            ->view('feeds.upload-category-uploads', compact('uploads', 'category','feedType'))
            ->header('Content-Type', $contentType);
    }

    public function uploadTagUploads(string $feedType, string $slug)
    {
        if (!in_array($feedType, ['rss', 'atom'])) {
            abort(404);
        }

        $contentType = $this->feedsService->viewContentType($feedType);
        $uploadTag = $this->feedsService->uploadTag($slug);
        $uploads = $uploadTag->uploads ?? [];

        return response()
            ->view('feeds.upload-tag-uploads', compact('uploads', 'uploadTag','feedType'))
            ->header('Content-Type', $contentType);
    }

    public function latestUploads(string $feedType)
    {
        if (!in_array($feedType, ['rss', 'atom'])) {
            abort(404);
        }

        $uploads = $this->feedsService->latest();
        $contentType = $this->feedsService->viewContentType($feedType);

        return response()
            ->view('feeds.latest-uploads', compact('uploads', 'feedType'))
            ->header('Content-Type', $contentType);
    }

    public function uploads(string $feedType)
    {
        if (!in_array($feedType, ['rss', 'atom'])) {
            abort(404);
        }

        $uploads = $this->feedsService->uploads();
        $contentType = $this->feedsService->viewContentType($feedType);

        return response()
            ->view('feeds.latest-uploads', compact('uploads', 'feedType'))
            ->header('Content-Type', $contentType);
    }
}
