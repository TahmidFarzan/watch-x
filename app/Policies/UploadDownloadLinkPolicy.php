<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UploadDownloadLink;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class UploadDownloadLinkPolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, UploadDownloadLink $uploadDownloadLink): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, UploadDownloadLink $uploadDownloadLink): Response
    {
        return Response::allow();
    }

    public function delete(User $user, UploadDownloadLink $uploadDownloadLink): Response
    {

        return Response::allow();
    }
}
