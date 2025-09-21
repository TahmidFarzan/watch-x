<?php
namespace App\Http\Controllers\BackOffice;

use App\Contracts\Service\BackOffice\UserServiceContract;
use App\Http\Requests\UserRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class UserManagerController extends Controller
{
    protected UserServiceContract $userService;

    public function __construct(UserServiceContract $userService)
    {
        $this->userService = $userService;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index()
    {
        return Inertia::render('back-office/user-manager/Index');
    }

    // User
    public function userIndex(Request $request)
    {
        $record = $this->userService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->userService->search($request);

        return Inertia::render('back-office/user-manager/users/Index', [
            'records' => $records,
        ]);
    }

    public function details(Request $request, $slug)
    {
        $record = $this->userService->record($slug);
        $record = $this->userService->lazyLoad($request, $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/user-manager/users/Details', [
            'record' => $record,
        ]);
    }

    public function userCreate()
    {
        $record = $this->userService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/user-manager/users/Create', [
            'record' => $record,
        ]);
    }

    public function userEdit(Request $request, $slug)
    {
        $record = $this->userService->record($slug);
        $record = $this->userService->lazyLoad($request, $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/user-manager/users/Create', [
            'record' => $record,
        ]);
    }

    public function userSave(UserRequest $request)
    {
        $record = $this->userService->new();
        Gate::authorize('create', $record);

        $result = $this->userService->save($request, $record);

        return to_route('back-office.user-manager.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function userUpdate(UserRequest $request, $slug)
    {
        $record = $this->userService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->userService->save($request, $record);

        return to_route('back-office.user-manager.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function userActive($slug)
    {
        $record = $this->userService->recordOnlyTrash($slug);
        Gate::authorize('update', $record);

        $result = $this->userService->active($record);

        return to_route('back-office.user-manager.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function userInactive($slug)
    {
        $record = $this->userService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->userService->inactive($record);

        return to_route('back-office.user-manager.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function userDelete($slug)
    {
        $record = $this->userService->recordWithTrash($slug);
        Gate::authorize('delete', $record);

        $result = $this->userService->delete($record);

        return to_route('back-office.user-manager.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
