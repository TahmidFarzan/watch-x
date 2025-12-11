<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UploadDownloadResolution;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class UploadDownloadResolutionPolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, UploadDownloadResolution $uploadDownloadResolution): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, UploadDownloadResolution $uploadDownloadResolution): Response
    {
        return Response::allow();
    }

    public function delete(User $user, UploadDownloadResolution $uploadDownloadResolution): Response
    {

        return Response::allow();
    }
}
