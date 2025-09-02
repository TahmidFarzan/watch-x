<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Media;
use Illuminate\Auth\Access\Response;

class MediaPolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, Media $record): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, Media $record): Response
    {
        return Response::allow();
    }

    public function delete(User $user, Media $record): Response
    {
        return Response::allow();
    }
}
