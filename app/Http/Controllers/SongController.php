<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSongRequest;
use App\Http\Requests\UpdateSongRequest;
use App\Models\Genre;
use App\Models\Song;
use App\Notifications\SongPublished;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Song::class);

        return view('songs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSongRequest $request)
    {
        dd($request->all());

        Gate::authorize('create', Song::class);

        $audio = $request->file('audio');
        $icon = $request->file('icon');

        $song = Auth::user()->songs()->create([
            'title' => $request->input('title'),
            'audio' => DB::raw('0x'.bin2hex(file_get_contents($audio->getRealPath()))),
            'audio_mime_type' => $audio->getMimeType(),
            'icon' => DB::raw('0x'.bin2hex(file_get_contents($icon->getRealPath()))),
            'icon_mime_type' => $icon->getMimeType(),
            'duration' => $request->integer('duration'),
        ]);

        $song->genres()->sync($request->array('genres'));

        Auth::user()->notify(new SongPublished($song));

        return redirect('/songs');
    }

    /**
     * Display the specified resource.
     */
    public function show(Song $song)
    {
        return view('songs.show', [
            'song' => $song,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Song $song)
    {
        Gate::authorize('update', $song);

        return view('songs.edit', [
            'song' => $song,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSongRequest $request, Song $song)
    {
        Gate::authorize('update', $song);

        $icon = $request->file('icon');
        $data = [
            'title' => $request->input('title'),
        ];

        if ($request->file('icon')) {
            $data += [
                'icon' => DB::raw('0x'.bin2hex(file_get_contents($icon->getRealPath()))),
                'icon_mime_type' => $icon->getMimeType(),
            ];
        }

        $song->update($data);

        return redirect("/songs/{$song->id}");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Song $song)
    {
        Gate::authorize('update', $song);

        $song->update(['is_active' => false]);

        return to_route('song.index');
    }

    public function inactive()
    {
        Gate::authorize('create', Song::class);

        return view('songs.inactive', [
            'songs' => Auth::user()->songs->where('is_active', false),
        ]);
    }

    /**
     *  Restore the specified resource from storage.
     */
    public function restore(Song $song)
    {
        Gate::authorize('update', $song);

        $song->update(['is_active' => true]);

        return redirect('/songs');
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
}
