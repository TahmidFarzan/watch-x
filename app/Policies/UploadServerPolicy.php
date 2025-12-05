<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UploadServer;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class UploadServerPolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, UploadServer $uploadServer): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, UploadServer $uploadServer): Response
    {
        return Response::allow();
    }

    public function delete(User $user, UploadServer $uploadServer): Response
    {

        return Response::allow();
    }
}
