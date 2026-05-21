<?php

namespace App\Http\Controllers\BackOffice;

use App\Services\BackOffice\UploadService;
use App\Services\BackOffice\UploadDownloadLinkService;
use App\Services\BackOffice\UploadCategoryService;
use App\Services\BackOffice\UploadTagService;
use App\Services\BackOffice\UploadDownloadResolutionService;
use App\Http\Controllers\Controller;
use App\Http\Requests\UploadRequest;
use App\Http\Requests\UploadTagRequest;
use App\Http\Requests\UploadCategoryRequest;
use App\Http\Requests\UploadDownloadLinkRequest;
use App\Http\Requests\UploadDownloadResolutionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class UploadManagerController extends Controller
{
    protected UploadService $uploadService;

    protected UploadTagService $uploadTagService;
    protected UploadDownloadLinkService $uploadDownloadLinkService;
    protected UploadCategoryService $uploadCategoryService;
    protected UploadDownloadResolutionService $uploadDownloadResolutionService;

    public function __construct(
        UploadService $uploadService,
        UploadTagService $uploadTagService,
        UploadDownloadLinkService $uploadDownloadLinkService,
        UploadCategoryService $uploadCategoryService,
        UploadDownloadResolutionService $uploadDownloadResolutionService
    ) {
        $this->uploadService = $uploadService;
        $this->uploadTagService = $uploadTagService;
        $this->uploadCategoryService = $uploadCategoryService;

        $this->uploadDownloadLinkService = $uploadDownloadLinkService;
        $this->uploadDownloadResolutionService = $uploadDownloadResolutionService;

        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index()
    {
        return Inertia::render('back-office/upload-manager/Index');
    }

    public function uploadCategoryIndex(Request $request)
    {
        $uploadCategory = $this->uploadCategoryService->new();
        Gate::authorize('viewAny', $uploadCategory);

        $uploadCategories = $this->uploadCategoryService->search($request);

        return Inertia::render('back-office/upload-manager/upload-categories/Index', [
            'uploadCategories' => $uploadCategories,
        ]);
    }

    public function uploadCategoryDetails(string $slug)
    {
        $uploadCategory = $this->uploadCategoryService->findBySlug($slug);
        $uploadCategory = $this->uploadCategoryService->loadRelations($uploadCategory);

        Gate::authorize('view', $uploadCategory);

        return Inertia::render('back-office/upload-manager/upload-categories/Details', [
            'uploadCategory' => $uploadCategory,
        ]);
    }

    public function uploadCategoryCreate()
    {
        $uploadCategory = $this->uploadCategoryService->new();
        Gate::authorize('create', $uploadCategory);

        return Inertia::render('back-office/upload-manager/upload-categories/Create', [
            'uploadCategory' => $uploadCategory,
        ]);
    }

    public function uploadCategoryEdit(string $slug)
    {
        $uploadCategory = $this->uploadCategoryService->findBySlug($slug);
        $uploadCategory = $this->uploadCategoryService->loadRelations($uploadCategory);

        Gate::authorize('update', $uploadCategory);

        return Inertia::render('back-office/upload-manager/upload-categories/Create', [
            'uploadCategory' => $uploadCategory,
        ]);
    }

    public function uploadCategorySave(UploadCategoryRequest $request)
    {
        $uploadCategory = $this->uploadCategoryService->new();
        Gate::authorize('create', $uploadCategory);

        $result = $this->uploadCategoryService->save($request, $uploadCategory);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', $result);
    }

    public function uploadCategoryUpdate(UploadCategoryRequest $request, string $slug)
    {
        $uploadCategory = $this->uploadCategoryService->findBySlug($slug);
        Gate::authorize('update', $uploadCategory);

        $result = $this->uploadCategoryService->save($request, $uploadCategory);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', $result);
    }

    public function uploadCategoryActive(string $slug)
    {
        $uploadCategory = $this->uploadCategoryService->findBySlug($slug);
        Gate::authorize('update', $uploadCategory);

        $result = $this->uploadCategoryService->activate($uploadCategory);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', $result);
    }

    public function uploadCategoryInactive(string $slug)
    {
        $uploadCategory = $this->uploadCategoryService->findBySlug($slug);
        Gate::authorize('update', $uploadCategory);

        $result = $this->uploadCategoryService->deactivate($uploadCategory);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', $result);
    }

    public function uploadCategoryDelete(string $slug)
    {
        $uploadCategory = $this->uploadCategoryService->findBySlug($slug);
        Gate::authorize('delete', $uploadCategory);

        $result = $this->uploadCategoryService->delete($uploadCategory);

        return to_route('back-office.upload-manager.categories.index')->with('flash_message', $result);
    }

    public function uploadTagIndex(Request $request)
    {
        $uploadTag = $this->uploadTagService->new();

        Gate::authorize('viewAny', $uploadTag);

        $uploadTags = $this->uploadTagService->search($request);

        return Inertia::render('back-office/upload-manager/upload-tags/Index', [
            'uploadTags' => $uploadTags,
        ]);
    }

    public function uploadTagDetails(string $slug)
    {
        $uploadTag = $this->uploadTagService->findBySlug($slug);
        $uploadTag = $this->uploadTagService->loadRelations($uploadTag);

        Gate::authorize('view', $uploadTag);

        return Inertia::render('back-office/upload-manager/upload-tags/Details', [
            'uploadTag' => $uploadTag,
        ]);
    }

    public function uploadTagCreate()
    {
        $uploadTag = $this->uploadTagService->new();

        Gate::authorize('create', $uploadTag);

        return Inertia::render('back-office/upload-manager/upload-tags/Create', [
            'uploadTag' => $uploadTag,
        ]);
    }

    public function uploadTagEdit(string $slug)
    {
        $uploadTag = $this->uploadTagService->findBySlug($slug);

        Gate::authorize('update', $uploadTag);

        return Inertia::render('back-office/upload-manager/upload-tags/Create', [
            'uploadTag' => $uploadTag,
        ]);
    }

    public function uploadTagSave(UploadTagRequest $request)
    {
        $uploadTag = $this->uploadTagService->new();

        Gate::authorize('create', $uploadTag);

        $result = $this->uploadTagService->save($request, $uploadTag);

        return to_route('back-office.upload-manager.tags.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadTagUpdate(UploadTagRequest $request, string $slug)
    {
        $uploadTag = $this->uploadTagService->findBySlug($slug);

        Gate::authorize('update', $uploadTag);

        $result = $this->uploadTagService->save($request, $uploadTag);

        return to_route('back-office.upload-manager.tags.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadTagActive(string $slug)
    {
        $uploadTag = $this->uploadTagService->findBySlug($slug);

        Gate::authorize('update', $uploadTag);

        $result = $this->uploadTagService->active($uploadTag);

        return to_route('back-office.upload-manager.tags.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadTagInactive(string $slug)
    {
        $uploadTag = $this->uploadTagService->findBySlug($slug);

        Gate::authorize('update', $uploadTag);

        $result = $this->uploadTagService->inactive($uploadTag);

        return to_route('back-office.upload-manager.tags.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadTagDelete(string $slug)
    {
        $uploadTag = $this->uploadTagService->findBySlug($slug);

        Gate::authorize('delete', $uploadTag);

        $result = $this->uploadTagService->delete($uploadTag);

        return to_route('back-office.upload-manager.tags.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadDownloadResolutionIndex(Request $request)
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionService->new();

        Gate::authorize('viewAny', $uploadDownloadResolution);

        $uploadDownloadResolutions = $this->uploadDownloadResolutionService->search($request);

        return Inertia::render('back-office/upload-manager/upload-download-resolutions/Index', [
            'uploadDownloadResolutions' => $uploadDownloadResolutions,
        ]);
    }

    public function uploadDownloadResolutionDetails(string $slug)
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionService->findBySlug($slug);
        $uploadDownloadResolution = $this->uploadDownloadResolutionService->loadRelations($uploadDownloadResolution);

        Gate::authorize('view', $uploadDownloadResolution);

        return Inertia::render('back-office/upload-manager/upload-download-resolutions/Details', [
            'uploadDownloadResolution' => $uploadDownloadResolution,
        ]);
    }

    public function uploadDownloadResolutionCreate()
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionService->new();

        Gate::authorize('create', $uploadDownloadResolution);

        return Inertia::render('back-office/upload-manager/upload-download-resolutions/Create', [
            'uploadDownloadResolution' => $uploadDownloadResolution,
        ]);
    }

    public function uploadDownloadResolutionEdit(string $slug)
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionService->findBySlug($slug);

        Gate::authorize('update', $uploadDownloadResolution);

        return Inertia::render('back-office/upload-manager/upload-download-resolutions/Create', [
            'uploadDownloadResolution' => $uploadDownloadResolution,
        ]);
    }

    public function uploadDownloadResolutionSave(UploadDownloadResolutionRequest $request)
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionService->new();

        Gate::authorize('create', $uploadDownloadResolution);

        $result = $this->uploadDownloadResolutionService->save($request, $uploadDownloadResolution);

        return to_route('back-office.upload-manager.download-resolutions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadDownloadResolutionUpdate(UploadDownloadResolutionRequest $request, string $slug)
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionService->findBySlug($slug);

        Gate::authorize('update', $uploadDownloadResolution);

        $result = $this->uploadDownloadResolutionService->save($request, $uploadDownloadResolution);

        return to_route('back-office.upload-manager.download-resolutions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadDownloadResolutionDelete(string $slug)
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionService->findBySlug($slug);

        Gate::authorize('delete', $uploadDownloadResolution);

        $result = $this->uploadDownloadResolutionService->delete($uploadDownloadResolution);

        return to_route('back-office.upload-manager.download-resolutions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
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

    public function uploadDetails(string $slug)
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

    public function uploadEdit(string $slug)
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

    public function uploadDownloadLinkIndex(Request $request, $uploadSlug)
    {
        $uploadDownloadLink = $this->uploadDownloadLinkService->new();
        Gate::authorize('viewAny', $uploadDownloadLink);

        $upload = $this->uploadService->findBySlug($uploadSlug);
        $uploadDownloadLinks = $this->uploadDownloadLinkService->search($request, $upload);

        return Inertia::render('back-office/upload-manager/uploads/upload-download-links/Index', [
            'uploadDownloadLinks' => $uploadDownloadLinks,
            'upload' => $upload,
        ]);
    }

    public function uploadDownloadLinkDetails(string $uploadSlug, string $slug)
    {
        $upload = $this->uploadService->findBySlug($uploadSlug);
        $uploadDownloadLink = $this->uploadDownloadLinkService->findBySlug($upload,$slug);
        $uploadDownloadLink = $this->uploadDownloadLinkService->loadRelations($uploadDownloadLink);

        Gate::authorize('view', $uploadDownloadLink);

        return Inertia::render('back-office/upload-manager/uploads/upload-download-links/Details', [
            'uploadDownloadLink' => $uploadDownloadLink,
            'upload' => $upload,
        ]);
    }

    public function uploadDownloadLinkCreate(string $uploadSlug)
    {
        $upload = $this->uploadService->findBySlug($uploadSlug);
        $uploadDownloadLink = $this->uploadDownloadLinkService->new();
        Gate::authorize('create', $uploadDownloadLink);

        return Inertia::render('back-office/upload-manager/uploads/upload-download-links/Create', [
            'uploadDownloadLink' => $uploadDownloadLink,
            'upload' => $upload,
        ]);
    }

    public function uploadDownloadLinkEdit(string $uploadSlug, string $slug)
    {
        $upload = $this->uploadService->findBySlug($uploadSlug);
        $uploadDownloadLink = $this->uploadDownloadLinkService->findBySlug($upload,$slug);
        $uploadDownloadLink = $this->uploadDownloadLinkService->loadRelations($uploadDownloadLink);

        Gate::authorize('update', $uploadDownloadLink);

        return Inertia::render('back-office/upload-manager/uploads/upload-download-links/Create', [
            'uploadDownloadLink' => $uploadDownloadLink,
            'upload' => $upload,
        ]);
    }

    public function uploadDownloadLinkSave(UploadDownloadLinkRequest $request, string $uploadSlug)
    {
        $upload = $this->uploadService->findBySlug($uploadSlug);
        $uploadDownloadLink = $this->uploadDownloadLinkService->new();
        Gate::authorize('create', $uploadDownloadLink);

        $result = $this->uploadDownloadLinkService->save($request, $upload, $uploadDownloadLink);

        return to_route('back-office.upload-manager.uploads.download-links.index', ["uploadSlug"=>$upload->slug])->with('flash_message', $result);
    }

    public function uploadDownloadLinkUpdate(UploadDownloadLinkRequest $request, string $uploadSlug, string $slug)
    {
        $upload = $this->uploadService->findBySlug($uploadSlug);
        $uploadDownloadLink = $this->uploadDownloadLinkService->findBySlug($upload, $slug);
        Gate::authorize('update', $uploadDownloadLink);

        $result = $this->uploadDownloadLinkService->save($request, $upload, $uploadDownloadLink);

        return to_route('back-office.upload-manager.uploads.download-links.index', ["uploadSlug"=>$upload->slug])->with('flash_message', $result);
    }

    public function uploadDownloadLinkDelete(string $uploadSlug, string $slug)
    {
        $upload = $this->uploadService->findBySlug($uploadSlug);

        $uploadDownloadLink = $this->uploadDownloadLinkService->findBySlug($upload, $slug);
        Gate::authorize('delete', $uploadDownloadLink);

        $result = $this->uploadDownloadLinkService->delete($uploadDownloadLink);

        return to_route('back-office.upload-manager.uploads.download-links.index', ["uploadSlug"=>$upload->slug])->with('flash_message', $result);
    }

}
