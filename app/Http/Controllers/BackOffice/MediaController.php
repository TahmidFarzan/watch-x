<?php
namespace App\Http\Controllers\BackOffice;

use App\Contracts\Service\BackOffice\MediaServiceContract;
use App\Http\Controllers\Controller;
use App\Http\Requests\MediaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class MediaController extends Controller
{
    protected $mediaService;

    public function __construct(MediaServiceContract $mediaService)
    {
        $this->mediaService = $mediaService;
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        $record  = $this->mediaService->new();
        $records = $this->mediaService->search($request);

        Gate::authorize('viewAny', $record);

        return Inertia::render('back-office/medias/Index', [
            'records' => $records,
        ]);
    }

    public function add()
    {
        $record = $this->mediaService->new();
        Gate::authorize('create', $record);
        return Inertia::render('back-office/medias/Create', [
            'record' => $record,
        ]);
    }

    public function details(Request $request, $slug)
    {
        $record = $this->mediaService->record($slug);
        $record = $this->mediaService->lazyLoad($request, $record);
        Gate::authorize('view', $record);
        return Inertia::render('back-office/medias/Details', [
            'record' => $record,
        ]);
    }

    public function edit($slug)
    {
        $record = $this->mediaService->record($slug);
        Gate::authorize('update', $record);
        return Inertia::render('back-office/medias/Create', [
            'record' => $record,
        ]);
    }

    public function save(MediaRequest $request)
    {
        $record = $this->mediaService->new();
        Gate::authorize('create', $record);
        $result = $this->mediaService->save($request, $record, false);

        return to_route('back-office.medias.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function update(MediaRequest $request, $slug)
    {
        $record = $this->mediaService->record($slug);
        Gate::authorize('update', $record);
        $result = $this->mediaService->save($request, $record, true);

        return to_route('back-office.medias.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function delete($slug)
    {
        $record  = $this->mediaService->record($slug);
        $result = $this->mediaService->delete($record);

        return to_route('back-office.medias.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
