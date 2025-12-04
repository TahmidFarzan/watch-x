<?php

namespace App\Http\Controllers\BackOffice;

use App\Services\BackOffice\MediaManagementService;
use App\Http\Controllers\Controller;
use App\Http\Requests\MediaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class MediaManagementController extends Controller
{
    protected MediaManagementService $service;

    public function __construct(MediaManagementService $service)
    {
        $this->service = $service;
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        $media = $this->service->new();
        $medias = $this->service->search($request);

        Gate::authorize('viewAny', $media);

        return Inertia::render('back-office/medias/Index', [
            'medias' => $medias,
        ]);
    }

    public function add()
    {
        $media = $this->service->new();

        Gate::authorize('create', $media);

        return Inertia::render('back-office/medias/Create', [
            'media' => $media,
        ]);
    }

    public function details(Request $request, string $slug)
    {
        $media = $this->service->findBySlug($slug);
        $media = $this->service->loadRelations($media);

        Gate::authorize('view', $media);

        return Inertia::render('back-office/medias/Details', [
            'media' => $media,
        ]);
    }

    public function edit(string $slug)
    {
        $media = $this->service->findBySlug($slug);

        Gate::authorize('update', $media);

        return Inertia::render('back-office/medias/Create', [
            'media' => $media,
        ]);
    }

    public function save(MediaRequest $request)
    {
        $media = $this->service->new();

        Gate::authorize('create', $media);

        $result = $this->service->save($request, $media, false);

        return to_route('back-office.medias.index')->with('flash_message', [
            'message' => $result['message'],
            'status' => $result['status'],
        ]);
    }

    public function update(MediaRequest $request, string $slug)
    {
        $media = $this->service->findBySlug($slug);

        Gate::authorize('update', $media);

        $result = $this->service->save($request, $media, true);

        return to_route('back-office.medias.index')->with('flash_message', [
            'message' => $result['message'],
            'status' => $result['status'],
        ]);
    }

    public function delete(string $slug)
    {
        $media = $this->service->findBySlug($slug);

        Gate::authorize('delete', $media);

        $result = $this->service->delete($media);

        return to_route('back-office.medias.index')->with('flash_message', [
            'message' => $result['message'],
            'status' => $result['status'],
        ]);
    }
}
