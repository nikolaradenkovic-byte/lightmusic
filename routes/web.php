<?php

use Illuminate\Support\Facades\Route;
use App\Models\Song;

Route::get('/', function () {
    $songs = Song::query()
    ->when(request('state'), function($query, $state) {
        $query->where('state', $state);
    })
    ->get();

    return view('ideas', [
        'ideas' => $songs,
    ]);
});

Route::post('/ideas', function () {
    $song = request('idea');

    Song::create([
        'description' => $song,
        'state' => 'pending',
    ]);

    return redirect('/');
});

Route::view('/about', 'about');
Route::view('/contact', 'contact');

//Temporary
Route::get('/delete-ideas', function () {
    session()->forget('ideas');

    return redirect('/');
});
