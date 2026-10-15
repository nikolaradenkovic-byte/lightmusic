<?php

use App\Http\Controllers\SongController;
use Illuminate\Support\Facades\Route;

Route::get('/songs', [SongController::class, 'index']);
Route::get('/songs/create', [SongController::class, 'create']);
Route::post('/songs', [SongController::class, 'store']);
Route::get('/songs/{song}', [SongController::class, 'show']);
Route::get('/songs/{song}/edit', [SongController::class, 'edit']);
Route::patch('/songs/{song}', [SongController::class, 'update']);
Route::delete('/songs/{song}', [SongController::class, 'destroy']);
Route::get('/songs/{song}/stream', [SongController::class, 'stream']);
Route::get('/songs/{song}/icon', [SongController::class, 'icon']);

// redirect
Route::get('/', function () {
    return redirect('/songs');
});
