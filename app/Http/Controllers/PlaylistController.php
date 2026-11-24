<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlaylistRequest;
use App\Models\Playlist;
use Illuminate\Http\Request;
use App\Actions\CreatePlaylist;
use App\Actions\UpdatePlaylist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PlaylistController extends Controller
{
    public function index() {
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

    public function show(Playlist $playlist) {
        return view('playlists.show', [
            'playlist' => $playlist
        ]);
    }

    public function update(UpdatePlaylist $action, PlaylistRequest $request, Playlist $playlist) {
        $action->handle($request->safe()->all(), $playlist);

        return to_route('playlist.show', $playlist)->with('success', 'Playlist updated!');
    }

    public function store(CreatePlaylist $action, PlaylistRequest $request) {
        $action->handle($request->safe()->all());

        return to_route('playlist.index')->with('success', 'Playlist created!');
    }

    public function destroy(Playlist $playlist) {
        $playlist->delete();

        return to_route('playlist.index')->with('success', 'Playlist deleted!');
    }

    public function removeIcon(Playlist $playlist) {
        $playlist->update([
            'icon' => DB::raw('NULL'),
            'icon_mime_type' => null,
        ]);

        return to_route('playlist.show', $playlist)->with('success', 'Removed Featured Image.');
    }
}
