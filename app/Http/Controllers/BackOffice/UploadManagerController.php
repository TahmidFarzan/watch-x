<?php
namespace App\Http\Controllers\BackOffice;

use App\Contracts\Service\BackOffice\UploadServiceContract;
use App\Contracts\Service\BackOffice\UploadCategoryServiceContract;
use App\Http\Controllers\Controller;

use App\Http\Requests\UploadRequest;
use App\Http\Requests\UploadCategoryRequest;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class UploadManagerController extends Controller
{
    protected UploadServiceContract $uploadService;
    protected UploadCategoryServiceContract $uploadCategoryService;

    public function __construct(
        UploadServiceContract $uploadService,
        UploadCategoryServiceContract $uploadCategoryService
    ) {
        $this->uploadService = $uploadService;
        $this->uploadCategoryService = $uploadCategoryService;

        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index()
    {
        return Inertia::render('back-office/upload-manager/Index');
    }

    // UploadCategory
    public function uploadCategoryIndex(Request $request)
    {
        $record = $this->uploadCategoryService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->uploadCategoryService->search($request);

        return Inertia::render('back-office/upload-manager/upload-categories/Index', [
            'records' => $records,
        ]);
    }

    public function uploadCategoryDetails(Request $request, $slug)
    {
        $record = $this->uploadCategoryService->record($slug);

        $record = $this->uploadCategoryService->lazyLoad($request, $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/upload-manager/upload-categories/Details', [
            'record' => $record,
        ]);
    }

    public function uploadCategoryCreate()
    {
        $record = $this->uploadCategoryService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/upload-manager/upload-categories/Create', [
            'record' => $record,
        ]);
    }

    public function uploadCategoryEdit(Request $request, $slug)
    {
        $record = $this->uploadCategoryService->record($slug);
        $record = $this->uploadCategoryService->lazyLoad($request, $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/upload-manager/upload-categories/Create', [
            'record' => $record,
        ]);
    }

    public function uploadCategorySave(UploadCategoryRequest $request)
    {
        $record = $this->uploadCategoryService->new();
        Gate::authorize('create', $record);

        $result = $this->uploadCategoryService->save($request, $record);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadCategoryUpdate(UploadCategoryRequest $request, $slug)
    {
        $record = $this->uploadCategoryService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadCategoryService->save($request, $record);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadCategoryActive($slug)
    {
        $record = $this->uploadCategoryService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadCategoryService->active($record);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadCategoryInactive($slug)
    {
        $record = $this->uploadCategoryService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadCategoryService->inactive($record);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadCategoryDelete($slug)
    {
        $record = $this->uploadCategoryService->record($slug);
        Gate::authorize('delete', $record);

        $result = $this->uploadCategoryService->delete($record);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    // Upload
    public function uploadIndex(Request $request)
    {
        $record = $this->uploadService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->uploadService->search($request);

        return Inertia::render('back-office/upload-manager/uploads/Index', [
            'records' => $records,
        ]);
    }

    public function uploadDetails(Request $request, $slug)
    {
        $record = $this->uploadService->record($slug);

        $record = $this->uploadService->lazyLoad($request, $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/upload-manager/uploads/Details', [
            'record' => $record,
        ]);
    }

    public function uploadCreate()
    {
        $record = $this->uploadService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/upload-manager/uploads/Create', [
            'record' => $record,
        ]);
    }

    public function uploadEdit(Request $request, $slug)
    {
        $record = $this->uploadService->record($slug);
        $record = $this->uploadService->lazyLoad($request, $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/upload-manager/uploads/Create', [
            'record' => $record,
        ]);
    }

    public function uploadSave(UploadRequest $request)
    {
        $record = $this->uploadService->new();
        Gate::authorize('create', $record);

        $result = $this->uploadService->save($request, $record);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadUpdate(UploadRequest $request, $slug)
    {
        $record = $this->uploadService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadService->save($request, $record);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadActive($slug)
    {
        $record = $this->uploadService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadService->active($record);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadInactive($slug)
    {
        $record = $this->uploadService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadService->inactive($record);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadDelete($slug)
    {
        $record = $this->uploadService->record($slug);
        Gate::authorize('delete', $record);

        $result = $this->uploadService->delete($record);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }


}
