<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PlaylistUserController extends Controller
{
    public function store(Request $request, Playlist $playlist)
    {
        Gate::authorize('update', [$playlist, Auth::user()]);

        $validated = $request->validate([
            'username' => ['required', 'string', 'exists:users,username'],
        ]);

        $user = User::where('username', $validated['username'])->firstOrFail();

        if ($playlist->users()->where('users.id', $user->id)->exists()) {
            return back()->withErrors([
                'username' => "{$user->username} already has access to {$playlist->name}.",
            ]);
        }

        $playlist->users()->attach($user->id);

        return back()->with('success', "Added {$user->username} to {$playlist->name}.");
    }

    public function destroy(Playlist $playlist, User $user)
    {
        Gate::authorize('update', [$playlist, Auth::user()]);

        if ($user->id == Auth::id()) {
            return back()->with('success', 'You cant remove yourself');
        }

        $playlist->users()->detach($user->id);

        return back()->with('success', "Removed song from {$playlist->name}.");
    }
}
