<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function update(User $user, User $updatedUser): Response
    {
        return $user->id == $updatedUser->id ? Response::allow() : Response::denyAsNotFound();
    }
}
