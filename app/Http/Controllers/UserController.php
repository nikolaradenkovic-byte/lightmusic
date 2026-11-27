<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function show(User $user) {
        return view('users.show', [
            'user' => $user,
        ]);
    }

    public function follow(User $user) {
        $result = Auth::user()->following()->toggle($user);

        if(count($result['detached']) > 0) {
            $user->decrement('follower_count');
        } elseif(count($result['attached']) > 0) {
            $user->increment('follower_count');
        }

        return back();
    }
}
