<?php

namespace App\Policies;

use App\Models\Playlist;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PlaylistPolicy
{
    public function update(User $user, Playlist $playlist)
    {
        return $user->playlists->contains($playlist) ? Response::allow() : Response::denyAsNotFound();
    }
}
