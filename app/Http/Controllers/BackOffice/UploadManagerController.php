<?php
namespace App\Http\Controllers\BackOffice;

use App\Services\BackOffice\UploadManagementService;
use App\Services\BackOffice\UploadCategoryManagementService;
use App\Http\Controllers\Controller;

use App\Http\Requests\UploadRequest;
use App\Http\Requests\UploadCategoryRequest;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class UploadManagerController extends Controller
{
    protected UploadManagementService $uploadManagementService;
    protected UploadCategoryManagementService $uploadCategoryManagementService;

    public function __construct(
        UploadManagementService $uploadManagementService,
        UploadCategoryManagementService $uploadCategoryManagementService
    ) {
        $this->uploadManagementService = $uploadManagementService;
        $this->uploadCategoryManagementService = $uploadCategoryManagementService;

        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index()
    {
        return Inertia::render('back-office/upload-manager/Index');
    }

    // UploadCategory
    public function uploadCategoryIndex(Request $request)
    {
        $record = $this->uploadCategoryManagementService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->uploadCategoryManagementService->search($request);

        return Inertia::render('back-office/upload-manager/upload-categories/Index', [
            'records' => $records,
        ]);
    }

    public function uploadCategoryDetails(Request $request, $slug)
    {
        $record = $this->uploadCategoryManagementService->record($slug);

        $record = $this->uploadCategoryManagementService->lazyLoad( $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/upload-manager/upload-categories/Details', [
            'record' => $record,
        ]);
    }

    public function uploadCategoryCreate()
    {
        $record = $this->uploadCategoryManagementService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/upload-manager/upload-categories/Create', [
            'record' => $record,
        ]);
    }

    public function uploadCategoryEdit(Request $request, $slug)
    {
        $record = $this->uploadCategoryManagementService->record($slug);
        $record = $this->uploadCategoryManagementService->lazyLoad( $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/upload-manager/upload-categories/Create', [
            'record' => $record,
        ]);
    }

    public function uploadCategorySave(UploadCategoryRequest $request)
    {
        $record = $this->uploadCategoryManagementService->new();
        Gate::authorize('create', $record);

        $result = $this->uploadCategoryManagementService->save($request, $record);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadCategoryUpdate(UploadCategoryRequest $request, $slug)
    {
        $record = $this->uploadCategoryManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadCategoryManagementService->save($request, $record);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadCategoryActive($slug)
    {
        $record = $this->uploadCategoryManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadCategoryManagementService->active($record);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadCategoryInactive($slug)
    {
        $record = $this->uploadCategoryManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadCategoryManagementService->inactive($record);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadCategoryDelete($slug)
    {
        $record = $this->uploadCategoryManagementService->record($slug);
        Gate::authorize('delete', $record);

        $result = $this->uploadCategoryManagementService->delete($record);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    // Upload
    public function uploadIndex(Request $request)
    {
        $record = $this->uploadManagementService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->uploadManagementService->search($request);

        return Inertia::render('back-office/upload-manager/uploads/Index', [
            'records' => $records,
        ]);
    }

    public function uploadDetails(Request $request, $slug)
    {
        $record = $this->uploadManagementService->record($slug);

        $record = $this->uploadManagementService->lazyLoad( $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/upload-manager/uploads/Details', [
            'record' => $record,
        ]);
    }

    public function uploadCreate()
    {
        $record = $this->uploadManagementService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/upload-manager/uploads/Create', [
            'record' => $record,
        ]);
    }

    public function uploadEdit(Request $request, $slug)
    {
        $record = $this->uploadManagementService->record($slug);
        $record = $this->uploadManagementService->lazyLoad( $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/upload-manager/uploads/Create', [
            'record' => $record,
        ]);
    }

    public function uploadSave(UploadRequest $request)
    {
        $record = $this->uploadManagementService->new();
        Gate::authorize('create', $record);

        $result = $this->uploadManagementService->save($request, $record);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadUpdate(UploadRequest $request, $slug)
    {
        $record = $this->uploadManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadManagementService->save($request, $record);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadActive($slug)
    {
        $record = $this->uploadManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadManagementService->active($record);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadInactive($slug)
    {
        $record = $this->uploadManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadManagementService->inactive($record);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadDelete($slug)
    {
        $record = $this->uploadManagementService->record($slug);
        Gate::authorize('delete', $record);

        $result = $this->uploadManagementService->delete($record);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }


}
