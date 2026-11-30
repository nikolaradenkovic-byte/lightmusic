<?php

namespace App\Policies;

use App\Models\Album;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AlbumPolicy
{
    public function update(User $user, Album $album)
    {
        return $user->albums->contains($album) ? Response::allow() : Response::denyAsNotFound();
    }
}
