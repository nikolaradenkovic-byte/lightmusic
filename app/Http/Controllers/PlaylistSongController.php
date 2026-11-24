<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use Illuminate\Http\Request;

class PlaylistSongController extends Controller
{
    public function store(Request $request, Playlist $playlist) {
        $validated = $request->validate([
            'song_id' => ['required', 'uuid', 'exists:songs,id'],
        ]);

        $nextPosition = ($playlist->songs()->max('position') ?? 0) + 1;

        $playlist->songs()->syncWithoutDetaching([
            $validated['song_id'] => ['position' => $nextPosition],
        ]);

        return back()->with('success', "Added to {$playlist->name}.");
    }

    public function destroy() {

    }

    public function reorder() {

    }
}
