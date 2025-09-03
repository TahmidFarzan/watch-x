<?php
namespace App\Http\Controllers\BackOffice;

use App\Contracts\Service\BackOffice\UploadCategoryServiceContract;
use App\Http\Controllers\Controller;

use App\Http\Requests\UploadCategoryRequest;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class UploadController extends Controller
{
    protected UploadCategoryServiceContract $uploadCategoryService;

    public function __construct(UploadCategoryServiceContract $uploadCategoryService) {
        $this->uploadCategoryService = $uploadCategoryService;

        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index()
    {
        return Inertia::render('BackOffice/Upload/Index');
    }

    // UploadCategory
    public function uploadCategoryIndex(Request $request)
    {
        $record = $this->uploadCategoryService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->uploadCategoryService->search($request);
        $records->getCollection()->load('parent');

        return Inertia::render('BackOffice/Upload/UploadCategories/Index', [
            'records' => $records,
        ]);
    }

    public function uploadCategoryDetails(Request $request, $slug)
    {
        $record = $this->uploadCategoryService->record($slug);

        $record = $this->uploadCategoryService->lazyLoad($request, $record);

        Gate::authorize('create', $record);

        return Inertia::render('BackOffice/Upload/UploadCategories/Details', [
            'record' => $record,
        ]);
    }

    public function uploadCategoryCreate()
    {
        $record = $this->uploadCategoryService->new();
        Gate::authorize('create', $record);

        return Inertia::render('BackOffice/Upload/UploadCategories/Create', [
            'record' => $record,
        ]);
    }

    public function uploadCategoryEdit(Request $request, $slug)
    {
        $record = $this->uploadCategoryService->record($slug);
        $record = $this->uploadCategoryService->lazyLoad($request, $record);
        Gate::authorize('update', $record);

        return Inertia::render('BackOffice/Upload/UploadCategories/Create', [
            'record' => $record,
        ]);
    }

    public function uploadCategorySave(UploadCategoryRequest $request)
    {
        $record = $this->uploadCategoryService->new();
        Gate::authorize('create', $record);

        $result = $this->uploadCategoryService->save($request, $record);

        return to_route('back-office.upload.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadCategoryUpdate(UploadCategoryRequest $request, $slug)
    {
        $record = $this->uploadCategoryService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadCategoryService->save($request, $record);

        return to_route('back-office.upload.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadCategoryActive($slug)
    {
        $record = $this->uploadCategoryService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadCategoryService->active($record);

        return to_route('back-office.upload.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadCategoryInactive($slug)
    {
        $record = $this->uploadCategoryService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->uploadCategoryService->inactive($record);

        return to_route('back-office.upload.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadCategoryDelete($slug)
    {
        $record = $this->uploadCategoryService->record($slug);
        Gate::authorize('delete', $record);

        $result = $this->uploadCategoryService->delete($record);

        return to_route('back-office.upload.categories.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
