<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class AlbumSongController extends Controller
{
    public function store(Request $request, Album $album)
    {
        Gate::authorize('update', [$album, Auth::user()]);

        $validated = $request->validate([
            'song_id' => ['required', 'uuid', 'exists:songs,id'],
        ]);

        $exists = $album->songs()->where('songs.id', $validated['song_id'])->exists();

        if ($exists) {
            return back()->with('success', "Already in {$album->name}.");
        }

        $nextPosition = ($album->songs()->max('position') ?? 0) + 1;

        $album->songs()->attach($validated['song_id'], [
            'position' => $nextPosition,
        ]);

        return back()->with('success', 'Added to album.');
    }

    public function destroy(Request $request, Album $album, Song $song)
    {
        Gate::authorize('update', [$album, Auth::user()]);

        $album->songs()->detach($song->id);

        $remainingIds = $album->songs()->get();

        foreach ($remainingIds as $index => $songId) {
            $album->songs()->updateExistingPivot($songId, [
                'position' => $index + 1,
            ]);
        }

        return back()->with('success', "Removed song from {$album->name}.");
    }

    public function reorder(Request $request, Album $album, Song $song)
    {
        Gate::authorize('update', [$album, Auth::user()]);

        $validated = $request->validate([
            'direction' => ['required', 'in:up,down'],
        ]);

        $songs = $album->songs()->get();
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

        $album->songs()->updateExistingPivot($song->id, [
            'position' => $otherSong->pivot->position,
        ]);
        $album->songs()->updateExistingPivot($otherSong->id, [
            'position' => $songs[$currentIndex]->pivot->position,
        ]);

        return back();
    }
}
