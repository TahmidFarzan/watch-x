<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UploadResolution;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class UploadResolutionPolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, UploadResolution $uploadResolution): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, UploadResolution $uploadResolution): Response
    {
        return Response::allow();
    }

    public function delete(User $user, UploadResolution $uploadResolution): Response
    {

        return Response::allow();
    }
}
