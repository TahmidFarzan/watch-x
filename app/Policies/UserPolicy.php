<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class UserPolicy
{
    public function viewAny(User $loginUser): Response
    {
        return Response::allow();
    }

    public function view(User $loginUser, User $user): Response
    {
        return Response::allow();
    }

    public function create(User $loginUser): Response
    {
        return Response::allow();
    }

    public function update(User $loginUser, User $user): Response
    {
        return Response::allow();
    }

    public function delete(User $loginUser, User $user): Response
    {

        return Response::allow();
    }
}
