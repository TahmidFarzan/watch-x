<?php

namespace App\Http\Controllers\BackOffice;

use App\Services\BackOffice\UploadManagementService;
use App\Services\BackOffice\UploadDownloadLinkManagementService;
use App\Services\BackOffice\UploadCategoryManagementService;
use App\Services\BackOffice\UploadTagManagementService;
use App\Services\BackOffice\UploadDownloadResolutionManagementService;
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
    protected UploadManagementService $uploadManagementService;

    protected UploadTagManagementService $uploadTagManagementService;
    protected UploadDownloadLinkManagementService $uploadDownloadLinkManagementService;
    protected UploadCategoryManagementService $uploadCategoryManagementService;
    protected UploadDownloadResolutionManagementService $uploadDownloadResolutionManagementService;

    public function __construct(
        UploadManagementService $uploadManagementService,
        UploadTagManagementService $uploadTagManagementService,
        UploadDownloadLinkManagementService $uploadDownloadLinkManagementService,
        UploadCategoryManagementService $uploadCategoryManagementService,
        UploadDownloadResolutionManagementService $uploadDownloadResolutionManagementService
    ) {
        $this->uploadManagementService = $uploadManagementService;
        $this->uploadTagManagementService = $uploadTagManagementService;
        $this->uploadCategoryManagementService = $uploadCategoryManagementService;

        $this->uploadDownloadLinkManagementService = $uploadDownloadLinkManagementService;
        $this->uploadDownloadResolutionManagementService = $uploadDownloadResolutionManagementService;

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

    public function uploadTagIndex(Request $request)
    {
        $uploadTag = $this->uploadTagManagementService->new();

        Gate::authorize('viewAny', $uploadTag);

        $uploadTags = $this->uploadTagManagementService->search($request);

        return Inertia::render('back-office/upload-manager/upload-tags/Index', [
            'uploadTags' => $uploadTags,
        ]);
    }

    public function uploadTagDetails(string $slug)
    {
        $uploadTag = $this->uploadTagManagementService->findBySlug($slug);
        $uploadTag = $this->uploadTagManagementService->loadRelations($uploadTag);

        Gate::authorize('create', $uploadTag);

        return Inertia::render('back-office/upload-manager/upload-tags/Details', [
            'uploadTag' => $uploadTag,
        ]);
    }

    public function uploadTagCreate()
    {
        $uploadTag = $this->uploadTagManagementService->new();

        Gate::authorize('create', $uploadTag);

        return Inertia::render('back-office/upload-manager/upload-tags/Create', [
            'uploadTag' => $uploadTag,
        ]);
    }

    public function uploadTagEdit(string $slug)
    {
        $uploadTag = $this->uploadTagManagementService->findBySlug($slug);

        Gate::authorize('update', $uploadTag);

        return Inertia::render('back-office/upload-manager/upload-tags/Create', [
            'uploadTag' => $uploadTag,
        ]);
    }

    public function uploadTagSave(UploadTagRequest $request)
    {
        $uploadTag = $this->uploadTagManagementService->new();

        Gate::authorize('create', $uploadTag);

        $result = $this->uploadTagManagementService->save($request, $uploadTag);

        return to_route('back-office.upload-manager.tags.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadTagUpdate(UploadTagRequest $request, string $slug)
    {
        $uploadTag = $this->uploadTagManagementService->findBySlug($slug);

        Gate::authorize('update', $uploadTag);

        $result = $this->uploadTagManagementService->save($request, $uploadTag);

        return to_route('back-office.upload-manager.tags.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadTagActive(string $slug)
    {
        $uploadTag = $this->uploadTagManagementService->findBySlug($slug);

        Gate::authorize('update', $uploadTag);

        $result = $this->uploadTagManagementService->active($uploadTag);

        return to_route('back-office.upload-manager.tags.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadTagInactive(string $slug)
    {
        $uploadTag = $this->uploadTagManagementService->findBySlug($slug);

        Gate::authorize('update', $uploadTag);

        $result = $this->uploadTagManagementService->inactive($uploadTag);

        return to_route('back-office.upload-manager.tags.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadTagDelete(string $slug)
    {
        $uploadTag = $this->uploadTagManagementService->findBySlug($slug);

        Gate::authorize('delete', $uploadTag);

        $result = $this->uploadTagManagementService->delete($uploadTag);

        return to_route('back-office.upload-manager.tags.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadDownloadResolutionIndex(Request $request)
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionManagementService->new();

        Gate::authorize('viewAny', $uploadDownloadResolution);

        $uploadDownloadResolutions = $this->uploadDownloadResolutionManagementService->search($request);

        return Inertia::render('back-office/upload-manager/upload-download-resolutions/Index', [
            'uploadDownloadResolutions' => $uploadDownloadResolutions,
        ]);
    }

    public function uploadDownloadResolutionDetails(string $slug)
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionManagementService->findBySlug($slug);
        $uploadDownloadResolution = $this->uploadDownloadResolutionManagementService->loadRelations($uploadDownloadResolution);

        Gate::authorize('create', $uploadDownloadResolution);

        return Inertia::render('back-office/upload-manager/upload-download-resolutions/Details', [
            'uploadDownloadResolution' => $uploadDownloadResolution,
        ]);
    }

    public function uploadDownloadResolutionCreate()
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionManagementService->new();

        Gate::authorize('create', $uploadDownloadResolution);

        return Inertia::render('back-office/upload-manager/upload-download-resolutions/Create', [
            'uploadDownloadResolution' => $uploadDownloadResolution,
        ]);
    }

    public function uploadDownloadResolutionEdit(string $slug)
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionManagementService->findBySlug($slug);

        Gate::authorize('update', $uploadDownloadResolution);

        return Inertia::render('back-office/upload-manager/upload-download-resolutions/Create', [
            'uploadDownloadResolution' => $uploadDownloadResolution,
        ]);
    }

    public function uploadDownloadResolutionSave(UploadDownloadResolutionRequest $request)
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionManagementService->new();

        Gate::authorize('create', $uploadDownloadResolution);

        $result = $this->uploadDownloadResolutionManagementService->save($request, $uploadDownloadResolution);

        return to_route('back-office.upload-manager.download-resolutions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadDownloadResolutionUpdate(UploadDownloadResolutionRequest $request, string $slug)
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionManagementService->findBySlug($slug);

        Gate::authorize('update', $uploadDownloadResolution);

        $result = $this->uploadDownloadResolutionManagementService->save($request, $uploadDownloadResolution);

        return to_route('back-office.upload-manager.download-resolutions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadDownloadResolutionDelete(string $slug)
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionManagementService->findBySlug($slug);

        Gate::authorize('delete', $uploadDownloadResolution);

        $result = $this->uploadDownloadResolutionManagementService->delete($uploadDownloadResolution);

        return to_route('back-office.upload-manager.download-resolutions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function uploadIndex(Request $request)
    {
        $upload = $this->uploadManagementService->new();
        Gate::authorize('viewAny', $upload);

        $uploads = $this->uploadManagementService->search($request);

        return Inertia::render('back-office/upload-manager/uploads/Index', [
            'uploads' => $uploads,
        ]);
    }

    public function uploadDetails(string $slug)
    {
        $upload = $this->uploadManagementService->findBySlug($slug);
        $upload = $this->uploadManagementService->loadRelations($upload);

        Gate::authorize('view', $upload);

        return Inertia::render('back-office/upload-manager/uploads/Details', [
            'upload' => $upload,
        ]);
    }

    public function uploadCreate()
    {
        $upload = $this->uploadManagementService->new();
        Gate::authorize('create', $upload);

        return Inertia::render('back-office/upload-manager/uploads/Create', [
            'upload' => $upload,
        ]);
    }

    public function uploadEdit(string $slug)
    {
        $upload = $this->uploadManagementService->findBySlug($slug);
        $upload = $this->uploadManagementService->loadRelations($upload);

        Gate::authorize('update', $upload);

        return Inertia::render('back-office/upload-manager/uploads/Create', [
            'upload' => $upload,
        ]);
    }

    public function uploadSave(UploadRequest $request)
    {
        $upload = $this->uploadManagementService->new();
        Gate::authorize('create', $upload);

        $result = $this->uploadManagementService->save($request, $upload);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', $result);
    }

    public function uploadUpdate(UploadRequest $request, string $slug)
    {
        $upload = $this->uploadManagementService->findBySlug($slug);
        Gate::authorize('update', $upload);

        $result = $this->uploadManagementService->save($request, $upload);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', $result);
    }

    public function uploadActive(string $slug)
    {
        $upload = $this->uploadManagementService->findBySlug($slug);
        Gate::authorize('update', $upload);

        $result = $this->uploadManagementService->activate($upload);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', $result);
    }

    public function uploadInactive(string $slug)
    {
        $upload = $this->uploadManagementService->findBySlug($slug);
        Gate::authorize('update', $upload);

        $result = $this->uploadManagementService->deactivate($upload);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', $result);
    }

    public function uploadDelete(string $slug)
    {
        $upload = $this->uploadManagementService->findBySlug($slug);
        Gate::authorize('delete', $upload);

        $result = $this->uploadManagementService->delete($upload);

        return to_route('back-office.upload-manager.uploads.index')->with('flash_message', $result);
    }

    public function uploadDownloadLinkIndex(Request $request, $uploadSlug)
    {
        $uploadDownloadLink = $this->uploadDownloadLinkManagementService->new();
        Gate::authorize('viewAny', $uploadDownloadLink);

        $upload = $this->uploadManagementService->findBySlug($uploadSlug);
        $uploadDownloadLinks = $this->uploadDownloadLinkManagementService->search($request, $upload);

        return Inertia::render('back-office/upload-manager/uploads/upload-download-links/Index', [
            'uploadDownloadLinks' => $uploadDownloadLinks,
            'upload' => $upload,
        ]);
    }

    public function uploadDownloadLinkDetails(string $uploadSlug, string $slug)
    {
        $upload = $this->uploadManagementService->findBySlug($uploadSlug);
        $uploadDownloadLink = $this->uploadDownloadLinkManagementService->findBySlug($upload,$slug);
        $uploadDownloadLink = $this->uploadDownloadLinkManagementService->loadRelations($uploadDownloadLink);

        Gate::authorize('view', $uploadDownloadLink);

        return Inertia::render('back-office/upload-manager/uploads/upload-download-links/Details', [
            'uploadDownloadLink' => $uploadDownloadLink,
            'upload' => $upload,
        ]);
    }

    public function uploadDownloadLinkCreate(string $uploadSlug)
    {
        $upload = $this->uploadManagementService->findBySlug($uploadSlug);
        $uploadDownloadLink = $this->uploadDownloadLinkManagementService->new();
        Gate::authorize('create', $uploadDownloadLink);

        return Inertia::render('back-office/upload-manager/uploads/upload-download-links/Create', [
            'uploadDownloadLink' => $uploadDownloadLink,
            'upload' => $upload,
        ]);
    }

    public function uploadDownloadLinkEdit(string $uploadSlug, string $slug)
    {
        $upload = $this->uploadManagementService->findBySlug($uploadSlug);
        $uploadDownloadLink = $this->uploadDownloadLinkManagementService->findBySlug($upload,$slug);
        $uploadDownloadLink = $this->uploadDownloadLinkManagementService->loadRelations($uploadDownloadLink);

        Gate::authorize('update', $uploadDownloadLink);

        return Inertia::render('back-office/upload-manager/uploads/upload-download-links/Create', [
            'uploadDownloadLink' => $uploadDownloadLink,
            'upload' => $upload,
        ]);
    }

    public function uploadDownloadLinkSave(UploadDownloadLinkRequest $request, string $uploadSlug)
    {
        $upload = $this->uploadManagementService->findBySlug($uploadSlug);
        $uploadDownloadLink = $this->uploadDownloadLinkManagementService->new();
        Gate::authorize('create', $uploadDownloadLink);

        $result = $this->uploadDownloadLinkManagementService->save($request, $upload, $uploadDownloadLink);

        return to_route('back-office.upload-manager.uploads.download.links.index', ["uploadSlug"=>$upload->slug])->with('flash_message', $result);
    }

    public function uploadDownloadLinkUpdate(UploadDownloadLinkRequest $request, string $uploadSlug, string $slug)
    {
        $upload = $this->uploadManagementService->findBySlug($uploadSlug);
        $uploadDownloadLink = $this->uploadDownloadLinkManagementService->findBySlug($upload, $slug);
        Gate::authorize('update', $uploadDownloadLink);

        $result = $this->uploadDownloadLinkManagementService->save($request, $upload, $uploadDownloadLink);

        return to_route('back-office.upload-manager.uploads.download.links.index', ["uploadSlug"=>$upload->slug])->with('flash_message', $result);
    }

    public function uploadDownloadLinkDelete(string $uploadSlug, string $slug)
    {
        $upload = $this->uploadManagementService->findBySlug($uploadSlug);

        $uploadDownloadLink = $this->uploadDownloadLinkManagementService->findBySlug($upload, $slug);
        Gate::authorize('delete', $uploadDownloadLink);

        $result = $this->uploadDownloadLinkManagementService->delete($uploadDownloadLink);

        return to_route('back-office.upload-manager.uploads.download.links.index', ["uploadSlug"=>$upload->slug])->with('flash_message', $result);
    }

}
