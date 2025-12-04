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
    protected UploadManagementService $uploadService;
    protected UploadCategoryManagementService $uploadCategoryManagementService;

    public function __construct(
        UploadManagementService $uploadService,
        UploadCategoryManagementService $uploadCategoryManagementService
    ) {
        $this->uploadService = $uploadService;
        $this->uploadCategoryManagementService = $uploadCategoryManagementService;

        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index()
    {
        return Inertia::render('back-office/upload-manager/Index');
    }

    public function uploadCategoryIndex(Request $request)
    {
        $uploadCategory = $this->uploadCategoryManagementService->new();
        Gate::authorize('viewAny', $uploadCategory);

        $uploadCategories = $this->uploadCategoryManagementService->search($request);

        return Inertia::render('back-office/upload-manager/upload-categories/Index', [
            'uploadCategories' => $uploadCategories,
        ]);
    }

    public function uploadCategoryDetails(string $slug)
    {
        $uploadCategory = $this->uploadCategoryManagementService->findBySlug($slug);
        $uploadCategory = $this->uploadCategoryManagementService->loadRelations($uploadCategory);

        Gate::authorize('view', $uploadCategory);

        return Inertia::render('back-office/upload-manager/upload-categories/Details', [
            'uploadCategory' => $uploadCategory,
        ]);
    }

    public function uploadCategoryCreate()
    {
        $uploadCategory = $this->uploadCategoryManagementService->new();
        Gate::authorize('create', $uploadCategory);

        return Inertia::render('back-office/upload-manager/upload-categories/Create', [
            'uploadCategory' => $uploadCategory,
        ]);
    }

    public function uploadCategoryEdit(string $slug)
    {
        $uploadCategory = $this->uploadCategoryManagementService->findBySlug($slug);
        $uploadCategory = $this->uploadCategoryManagementService->loadRelations($uploadCategory);

        Gate::authorize('update', $uploadCategory);

        return Inertia::render('back-office/upload-manager/upload-categories/Create', [
            'uploadCategory' => $uploadCategory,
        ]);
    }

    public function uploadCategorySave(UploadCategoryRequest $request)
    {
        $uploadCategory = $this->uploadCategoryManagementService->new();
        Gate::authorize('create', $uploadCategory);

        $result = $this->uploadCategoryManagementService->save($request, $uploadCategory);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', $result);
    }

    public function uploadCategoryUpdate(UploadCategoryRequest $request, string $slug)
    {
        $uploadCategory = $this->uploadCategoryManagementService->findBySlug($slug);
        Gate::authorize('update', $uploadCategory);

        $result = $this->uploadCategoryManagementService->save($request, $uploadCategory);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', $result);
    }

    public function uploadCategoryActive(string $slug)
    {
        $uploadCategory = $this->uploadCategoryManagementService->findBySlug($slug);
        Gate::authorize('update', $uploadCategory);

        $result = $this->uploadCategoryManagementService->activate($uploadCategory);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', $result);
    }

    public function uploadCategoryInactive(string $slug)
    {
        $uploadCategory = $this->uploadCategoryManagementService->findBySlug($slug);
        Gate::authorize('update', $uploadCategory);

        $result = $this->uploadCategoryManagementService->deactivate($uploadCategory);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', $result);
    }

    public function uploadCategoryDelete(string $slug)
    {
        $uploadCategory = $this->uploadCategoryManagementService->findBySlug($slug);
        Gate::authorize('delete', $uploadCategory);

        $result = $this->uploadCategoryManagementService->delete($uploadCategory);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', $result);
    }

    public function uploadIndex(Request $request)
    {
        $upload = $this->uploadService->new();
        Gate::authorize('viewAny', $upload);

        $uploads = $this->uploadService->search($request);

        return Inertia::render('back-office/upload-manager/uploads/Index', [
            'uploads' => $uploads,
        ]);
    }

    public function uploadDetails(Request $request, string $slug)
    {
        $upload = $this->uploadService->findBySlug($slug);
        $upload = $this->uploadService->loadRelations($upload);

        Gate::authorize('view', $upload);

        return Inertia::render('back-office/upload-manager/uploads/Details', [
            'upload' => $upload,
        ]);
    }

    public function uploadCreate()
    {
        $upload = $this->uploadService->new();
        Gate::authorize('create', $upload);

        return Inertia::render('back-office/upload-manager/uploads/Create', [
            'upload' => $upload,
        ]);
    }

    public function uploadEdit(Request $request, string $slug)
    {
        $upload = $this->uploadService->findBySlug($slug);
        $upload = $this->uploadService->loadRelations($upload);

        Gate::authorize('update', $upload);

        return Inertia::render('back-office/upload-manager/uploads/Create', [
            'upload' => $upload,
        ]);
    }

    public function uploadSave(UploadRequest $request)
    {
        $upload = $this->uploadService->new();
        Gate::authorize('create', $upload);

        $result = $this->uploadService->save($request, $upload);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', $result);
    }

    public function uploadUpdate(UploadRequest $request, string $slug)
    {
        $upload = $this->uploadService->findBySlug($slug);
        Gate::authorize('update', $upload);

        $result = $this->uploadService->save($request, $upload);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', $result);
    }

    public function uploadActive(string $slug)
    {
        $upload = $this->uploadService->findBySlug($slug);
        Gate::authorize('update', $upload);

        $result = $this->uploadService->activate($upload);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', $result);
    }

    public function uploadInactive(string $slug)
    {
        $upload = $this->uploadService->findBySlug($slug);
        Gate::authorize('update', $upload);

        $result = $this->uploadService->deactivate($upload);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', $result);
    }

    public function uploadDelete(string $slug)
    {
        $upload = $this->uploadService->findBySlug($slug);
        Gate::authorize('delete', $upload);

        $result = $this->uploadService->delete($upload);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', $result);
    }
}
