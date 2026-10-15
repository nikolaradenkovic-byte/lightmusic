<?php

use App\Models\Song;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// index
Route::get('/songs', function () {
    $songs = Song::select(['id', 'title', 'duration'])->get();

    return view('songs.index', [
        'songs' => $songs,
    ]);
});

// show
Route::get('/songs/{song}', function (Song $song) {
    return view('songs.show', [
        'song' => $song,
    ]);
});

// edit
Route::get('/songs/{song}/edit', function (Song $song) {
    return view('songs.edit', [
        'song' => $song,
    ]);
});

Route::patch('/songs/{song}', function (Song $song) {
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
});

// store
Route::post('/songs', function () {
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
});

// destroy
Route::delete('/songs/{song}', function (Song $song) {
    $song->delete();

    return redirect('/songs');
});

// stream
Route::get('/songs/{song}/stream', function (Song $song) {
    return response($song->audio)
        ->header('Content-Type', $song->audio_mime_type)
        ->header('Content-Length', strlen($song->audio))
        ->header('Accept-Ranges', 'bytes')
        ->header('Content-Disposition', 'inline');

});

Route::get('/songs/{song}/icon', function (Song $song) {
    return response($song->icon)
        ->header('Content-Type', $song->icon_mime_type)
        ->header('Content-Disposition', 'inline');
});

// redirect
Route::get('/', function () {
    return redirect('/songs');
});
