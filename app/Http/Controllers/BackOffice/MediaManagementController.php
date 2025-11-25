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
    protected MediaManagementService $mediaManagementService;

    public function __construct(MediaManagementService $mediaManagementService)
    {
        $this->mediaManagementService = $mediaManagementService;
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        $record  = $this->mediaManagementService->new();
        $records = $this->mediaManagementService->search($request);

        Gate::authorize('viewAny', $record);

        return Inertia::render('back-office/medias/Index', [
            'records' => $records,
        ]);
    }

    public function add()
    {
        $record = $this->mediaManagementService->new();
        Gate::authorize('create', $record);
        return Inertia::render('back-office/medias/Create', [
            'record' => $record,
        ]);
    }

    public function details(Request $request, $slug)
    {
        $record = $this->mediaManagementService->record($slug);
        $record = $this->mediaManagementService->lazyLoad( $record);
        Gate::authorize('view', $record);
        return Inertia::render('back-office/medias/Details', [
            'record' => $record,
        ]);
    }

    public function edit($slug)
    {
        $record = $this->mediaManagementService->record($slug);
        Gate::authorize('update', $record);
        return Inertia::render('back-office/medias/Create', [
            'record' => $record,
        ]);
    }

    public function save(MediaRequest $request)
    {
        $record = $this->mediaManagementService->new();
        Gate::authorize('create', $record);
        $result = $this->mediaManagementService->save($request, $record, false);

        return to_route('back-office.medias.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function update(MediaRequest $request, $slug)
    {
        $record = $this->mediaManagementService->record($slug);
        Gate::authorize('update', $record);
        $result = $this->mediaManagementService->save($request, $record, true);

        return to_route('back-office.medias.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function delete($slug)
    {
        $record  = $this->mediaManagementService->record($slug);
        $result = $this->mediaManagementService->delete($record);

        return to_route('back-office.medias.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
