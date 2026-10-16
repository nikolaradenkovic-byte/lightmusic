<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SongController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $songs = Song::select(['id', 'title', 'duration'])->get();

        return view('songs.index', [
            'songs' => $songs,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('songs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'min:5', 'max:255'],
            'audio' => ['required', 'file', 'mimes:mp3'],
            'icon' => ['required', 'file', 'mimes:webp'],
            'duration' => ['required', 'integer', 'min:5'],
        ]);

        // valid ->

        $audio = request()->file('audio');
        $icon = request()->file('icon');
        Song::create([
            'title' => request('title'),
            'audio' => DB::raw('0x'.bin2hex(file_get_contents($audio->getRealPath()))),
            'audio_mime_type' => $audio->getMimeType(),
            'icon' => DB::raw('0x'.bin2hex(file_get_contents($icon->getRealPath()))),
            'icon_mime_type' => $icon->getMimeType(),
            'duration' => request('duration'),
        ]);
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
        return view('songs.edit', [
            'song' => $song,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Song $song)
    {
        $request->validate([
            'title' => ['required', 'min:5', 'max:255'],
            'icon' => ['nullable', 'file', 'mimes:webp'],
        ]);

        $icon = request()->file('icon');
        $data = [
            'title' => request('title'),
        ];

        if(request()->file('icon')) {
            $data += [
                'icon' => DB::raw('0x'.bin2hex(file_get_contents($icon->getRealPath()))),
                'icon_mime_type' => $icon->getMimeType(),
            ];
        };

        $song->update($data);

        return redirect("/songs/{$song->id}");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Song $song)
    {
        $song->delete();

        return redirect('/songs');
    }

    /**
     * Stream the audio.
     */
    public function stream(Song $song) {
        return response($song->audio)
            ->header('Content-Type', $song->audio_mime_type)
            ->header('Content-Length', strlen($song->audio))
            ->header('Accept-Ranges', 'bytes')
            ->header('Content-Disposition', 'inline');
    }

    public function icon(Song $song) {
        return response($song->icon)
            ->header('Content-Type', $song->icon_mime_type)
            ->header('Content-Disposition', 'inline');
    }
}
