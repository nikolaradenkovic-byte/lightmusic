<?php

use Illuminate\Support\Facades\Route;
use App\Models\Song;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return redirect('/songs');
});

//index
Route::get('/songs', function() {
    $songs = Song::select(['id', 'title', 'duration'])->get();
    return view('songs.index', [
        'songs' => $songs,
    ]);
});


//show
Route::get('/songs/{song}', function (Song $song) {
    return view('songs.show', [
        'song' => $song,
    ]);
});


Route::get('/songs/{id}/stream', function ($id) {
    $song = Song::findOrFail($id);

    return response($song->audio)
    ->header('Content-Type', $song->audio_mime_type)
    ->header('Content-Length', strlen($song->audio))
    ->header('Accept-Ranges', 'bytes')
    ->header('Content-Disposition', 'inline');

});

Route::get('/songs/{id}/icon', function ($id) {
    $song = Song::findOrFail($id);

    return response($song->icon)
    ->header('Content-Type', $song->icon_mime_type)
    ->header('Content-Disposition', 'inline');
});


Route::post('/songs', function () {
    $audio = request()->file('audio');
    $icon = request()->file('icon');
    Song::create([
        'title' => request('title'),
        'audio' => DB::raw('0x' . bin2hex(file_get_contents($audio->getRealPath()))),
        'audio_mime_type' => $audio->getMimeType(),
        'icon' => DB::raw('0x' . bin2hex(file_get_contents($icon->getRealPath()))),
        'icon_mime_type' => $icon->getMimeType(),
        'duration' => request('duration'),
    ]);

    return redirect('/songs');
});

Route::put('/songs/{id}', function ($id) {
});

Route::delete('/songs/{id}', function ($id) {
    Song::findOrFail($id)->delete();
    return redirect('/songs');
});
