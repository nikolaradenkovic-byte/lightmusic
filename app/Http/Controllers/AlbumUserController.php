<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class AlbumUserController extends Controller
{
    public function store(Request $request, Album $album)
    {
        Gate::authorize('update', [$album, Auth::user()]);

        $validated = $request->validate([
            'username' => ['required', 'string', 'exists:users,username'],
        ]);

        $user = User::where('username', $validated['username'])->firstOrFail();

        if ($album->users()->where('users.id', $user->id)->exists()) {
            return back()->withErrors([
                'username' => "{$user->username} already has access to {$album->name}.",
            ]);
        }

        $album->users()->attach($user->id);

        return back()->with('success', "Added {$user->username} to {$album->name}.");
    }

    public function destroy(Album $album, User $user)
    {
        Gate::authorize('update', [$album, Auth::user()]);

        if ($user->id == Auth::id()) {
            return back()->with('success', 'You cant remove yourself');
        }

        $album->users()->detach($user->id);

        return back()->with('success', "Removed song from {$album->name}.");
    }
}
