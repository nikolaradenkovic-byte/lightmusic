<?php

namespace App\Http\Controllers;

use App\Actions\CreateSong;
use App\Actions\UpdateSong;
use App\Http\Requests\StoreSongRequest;
use App\Http\Requests\UpdateSongRequest;
use App\Models\Genre;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class SongController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $songs = $user
            ->songs()
            ->select([
            'songs.id',
            'songs.title',
            'songs.duration',
            'songs.is_active',
            'songs.created_at',
            ])
            ->when(in_array($request->is_active, ['true', 'false']), fn ($query) => $query->where('is_active', $request->is_active))
            ->latest()
            ->get();

        return view('songs.index', [
            'songs' => $songs,
            'genres' => Genre::orderBy('name')->get(),
            'statusCounts' => Song::statusCounts(Auth::user()),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSongRequest $request, CreateSong $action)
    {
        Gate::authorize('create', Song::class);

        $action->handle($request->safe()->all());

        return to_route('song.index')->with('success', 'Song created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Song $song)
    {
        return view('songs.show', [
            'song' => $song,
            'genres' => Genre::orderBy('name')->get(),
            'playlists' => Auth::user()->playlists,
            'albums' => Auth::user()->albums,
        ]);
    }

    public function like(Song $song)
    {
        $result = $song->favorites()->toggle(Auth::id());

        if (count($result['detached']) > 0) {
            $song->decrement('like_count');
        } elseif (count($result['attached']) > 0) {
            $song->increment('like_count');
        }

        return back();
    }

    public function history(Song $song)
    {
        $userId = Auth::id();
        $result = $song->history()->syncWithoutDetaching([
            $userId => ['created_at' => now()],
        ]);

        if (count($result['attached']) > 0) {
            $song->increment('view_count');
        }

        return back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSongRequest $request, Song $song, UpdateSong $action)
    {
        Gate::authorize('update', $song);

        $action->handle($request->safe()->all(), $song);

        return back()->with('success', 'Song updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Song $song)
    {
        Gate::authorize('update', $song);

        $song->delete();

        return to_route('song.index');
    }

    /**
     * Stream the audio.
     */
    public function stream(Song $song)
    {
        return response($song->audio)
            ->header('Content-Type', $song->audio_mime_type)
            ->header('Content-Length', strlen($song->audio))
            ->header('Accept-Ranges', 'bytes')
            ->header('Content-Disposition', 'inline');
    }

    public function icon(Song $song)
    {
        return response($song->icon)
            ->header('Content-Type', $song->icon_mime_type)
            ->header('Content-Disposition', 'inline');
    }

    public function recommend()
    {
        $user = Auth::user();

        $genres = $user->favoriteGenres()->pluck('genres.id')->all();
        $liked = $user->favorites()->pluck('songs.id')->all();
        $history = $user->history()->pluck('songs.id')->all();

        $songs = Song::select([
            'id',
            'title',
            'duration',
            'is_active',
            'created_at',
        ])->where('is_active', true)->with('genres:id,name')->get();

        $scores = [];

        foreach ($songs as $song) {

            $score = 0;

            if (in_array($song->id, $liked, true)) {
                $score -= 1;
            }

            if (in_array($song->id, $history, true)) {
                $score -= 1;
            }

            foreach ($song->genres as $genre) {
                if (in_array($genre->id, $genres, true)) {
                    $score += 2;
                }
            }

            $scores[$song->id] = $score;
        }

        $recommendedSongs = $songs
            ->shuffle()
            ->sortByDesc(fn (Song $song) => $scores[$song->id] ?? 0)
            ->values();

        return view('songs.recommend', [
            'songs' => $recommendedSongs,
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->string('q')->trim();

        $song = Song::search($query)->query(fn ($builder) => $builder->select([
            'id',
            'title',
            'duration',
            'is_active',
            'created_at',
        ]))->where('is_active', true)->get();

        return view('songs.search', [
            'songs' => $song,
        ]);
    }

    public function mylikes()
    {
        $user = Auth::user();

        $likedSongs = $user
            ->favorites()
            ->latest('favorites.created_at')
            ->get();

        return view('songs.like', [
            'songs' => $likedSongs,
        ]);
    }

    public function myhistory()
    {
        $user = Auth::user();

        $history = $user
            ->history()
            ->latest('histories.created_at')
            ->get();

        return view('songs.history', [
            'songs' => $history,
        ]);
    }
}
