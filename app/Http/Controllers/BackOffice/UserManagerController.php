<?php
namespace App\Http\Controllers\BackOffice;

use App\Services\BackOffice\UserManagementService;
use App\Http\Requests\UserRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class UserManagerController extends Controller
{
    protected UserManagementService $userManagementService;

    public function __construct(UserManagementService $userManagementService)
    {
        $this->userManagementService = $userManagementService;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index()
    {
        return Inertia::render('back-office/user-manager/Index');
    }

    // User
    public function userIndex(Request $request)
    {
        $record = $this->userManagementService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->userManagementService->search($request);

        return Inertia::render('back-office/user-manager/users/Index', [
            'records' => $records,
        ]);
    }

    public function details(Request $request, $slug)
    {
        $record = $this->userManagementService->record($slug);
        $record = $this->userManagementService->lazyLoad( $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/user-manager/users/Details', [
            'record' => $record,
        ]);
    }

    public function userCreate()
    {
        $record = $this->userManagementService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/user-manager/users/Create', [
            'record' => $record,
        ]);
    }

    public function userEdit(Request $request, $slug)
    {
        $record = $this->userManagementService->record($slug);
        $record = $this->userManagementService->lazyLoad( $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/user-manager/users/Create', [
            'record' => $record,
        ]);
    }

    public function userSave(UserRequest $request)
    {
        $record = $this->userManagementService->new();
        Gate::authorize('create', $record);

        $result = $this->userManagementService->save($request, $record);

        return to_route('back-office.user-manager.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function userUpdate(UserRequest $request, $slug)
    {
        $record = $this->userManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->userManagementService->save($request, $record);

        return to_route('back-office.user-manager.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function userActive($slug)
    {
        $record = $this->userManagementService->recordOnlyTrash($slug);
        Gate::authorize('update', $record);

        $result = $this->userManagementService->active($record);

        return to_route('back-office.user-manager.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function userInactive($slug)
    {
        $record = $this->userManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->userManagementService->inactive($record);

        return to_route('back-office.user-manager.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function userDelete($slug)
    {
        $record = $this->userManagementService->recordWithTrash($slug);
        Gate::authorize('delete', $record);

        $result = $this->userManagementService->delete($record);

        return to_route('back-office.user-manager.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
