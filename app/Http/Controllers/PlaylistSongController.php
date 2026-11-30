<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PlaylistSongController extends Controller
{
    public function store(Request $request, Playlist $playlist)
    {
        Gate::authorize('update', [$playlist, Auth::user()]);

        $validated = $request->validate([
            'song_id' => ['required', 'uuid', 'exists:songs,id'],
        ]);

        $exists = $playlist->songs()->where('songs.id', $validated['song_id'])->exists();

        if ($exists) {
            return back()->with('success', "Already in {$playlist->name}.");
        }

        $nextPosition = ($playlist->songs()->max('position') ?? 0) + 1;

        $playlist->songs()->attach($validated['song_id'], [
            'position' => $nextPosition,
        ]);

        return back()->with('success', 'Added to playlist.');
    }

    public function destroy(Request $request, Playlist $playlist, Song $song)
    {
        Gate::authorize('update', [$playlist, Auth::user()]);

        $playlist->songs()->detach($song->id);

        $remainingIds = $playlist->songs()->get();

        foreach ($remainingIds as $index => $songId) {
            $playlist->songs()->updateExistingPivot($songId, [
                'position' => $index + 1,
            ]);
        }

        return back()->with('success', "Removed song from {$playlist->name}.");
    }

    public function reorder(Request $request, Playlist $playlist, Song $song)
    {
        Gate::authorize('update', [$playlist, Auth::user()]);

        $validated = $request->validate([
            'direction' => ['required', 'in:up,down'],
        ]);

        $songs = $playlist->songs()->get();
        $currentIndex = $songs->search(
            fn ($s) => strtolower((string) $s->id) === strtolower((string) $song->id)
        );

        if ($currentIndex === false) {
            return back();
        }

        $targetIndex = $validated['direction'] === 'up' ? $currentIndex - 1 : $currentIndex + 1;

        if (! isset($songs[$targetIndex])) {
            return back();
        }

        $otherSong = $songs[$targetIndex];

        $playlist->songs()->updateExistingPivot($song->id, [
            'position' => $otherSong->pivot->position,
        ]);
        $playlist->songs()->updateExistingPivot($otherSong->id, [
            'position' => $songs[$currentIndex]->pivot->position,
        ]);

        return back();
    }
}
