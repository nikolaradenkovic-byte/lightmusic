<?php

namespace App\Http\Controllers;

use App\Actions\CreatePlaylist;
use App\Actions\UpdatePlaylist;
use App\Http\Requests\PlaylistRequest;
use App\Models\Playlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PlaylistController extends Controller
{
    public function index()
    {
        $playlists = Auth::user()->playlists;

        return view('playlists.index', [
            'playlists' => $playlists,
        ]);
    }

    public function icon(Playlist $playlist)
    {
        return response($playlist->icon)
            ->header('Content-Type', $playlist->icon_mime_type)
            ->header('Content-Disposition', 'inline');
    }

    public function show(Playlist $playlist)
    {
        return view('playlists.show', [
            'playlist' => $playlist,
        ]);
    }

    public function update(UpdatePlaylist $action, PlaylistRequest $request, Playlist $playlist)
    {
        Gate::authorize('update', [$playlist, Auth::user()]);

        $action->handle($request->safe()->all(), $playlist);

        return to_route('playlist.show', $playlist)->with('success', 'Playlist updated!');
    }

    public function store(CreatePlaylist $action, PlaylistRequest $request)
    {
        $action->handle($request->safe()->all());

        return to_route('playlist.index')->with('success', 'Playlist created!');
    }

    public function destroy(Playlist $playlist)
    {
        Gate::authorize('update', [$playlist, Auth::user()]);

        $playlist->delete();

        return to_route('playlist.index')->with('success', 'Playlist deleted!');
    }

    public function removeIcon(Playlist $playlist)
    {
        Gate::authorize('update', [$playlist, Auth::user()]);

        $playlist->update([
            'icon' => DB::raw('NULL'),
            'icon_mime_type' => null,
        ]);

        return to_route('playlist.show', $playlist)->with('success', 'Removed Featured Image.');
    }
}
