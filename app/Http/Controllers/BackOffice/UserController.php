<?php

namespace App\Http\Controllers\BackOffice;

use App\Services\BackOffice\UserService;
use App\Http\Requests\UserRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class UserManagerController extends Controller
{
    protected UserService $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index(Request $request)
    {
        $user = $this->service->new();
        Gate::authorize('viewAny', $user);

        $users = $this->service->search($request);

        return Inertia::render('back-office/users/Index', [
            'users' => $users,
        ]);
    }

    public function details(string $slug)
    {
        $user = $this->service->findBySlug($slug);
        $user = $this->service->loadRelations($user);

        Gate::authorize('view', $user);

        return Inertia::render('back-office/users/Details', [
            'user' => $user,
        ]);
    }

    public function xreate()
    {
        $user = $this->service->new();
        Gate::authorize('create', $user);

        return Inertia::render('back-office/users/Create', [
            'user' => $user,
        ]);
    }

    public function edit(string $slug)
    {
        $user = $this->service->findBySlug($slug);
        $user = $this->service->loadRelations($user);

        Gate::authorize('update', $user);

        return Inertia::render('back-office/users/Create', [
            'user' => $user,
        ]);
    }

    public function save(UserRequest $request)
    {
        $user = $this->service->new();
        Gate::authorize('create', $user);

        $result = $this->service->save($request, $user);

        return to_route('back-office.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status' => $result['status'],
        ]);
    }

    public function update(UserRequest $request, string $slug)
    {
        $user = $this->service->findBySlug($slug);

        Gate::authorize('update', $user);

        $result = $this->service->save($request, $user);

        return to_route('back-office.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status' => $result['status'],
        ]);
    }

    public function active(string $slug)
    {
        $user = $this->service->findTrashedBySlug($slug);

        Gate::authorize('update', $user);

        $result = $this->service->activate($user);

        return to_route('back-office.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status' => $result['status'],
        ]);
    }

    public function inactive(string $slug)
    {
        $user = $this->service->findBySlug($slug);

        Gate::authorize('update', $user);

        $result = $this->service->deactivate($user);

        return to_route('back-office.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status' => $result['status'],
        ]);
    }

    public function delete(string $slug)
    {
        $user = $this->service->findWithTrashedBySlug($slug);

        Gate::authorize('delete', $user);

        $result = $this->service->delete($user);

        return to_route('back-office.users.index')->with('flash_message', [
            'message' => $result['message'],
            'status' => $result['status'],
        ]);
    }
}
