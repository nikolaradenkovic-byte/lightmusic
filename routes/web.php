<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\SongController;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/songs');
// Route::get('/', fn () => view('welcome'));

Route::middleware('auth')->group(function () {
    Route::get('/songs', [SongController::class, 'index'])->name('song.index');
    Route::get('/songs/create', [SongController::class, 'create']);
    Route::get('/songs/inactive', [SongController::class, 'inactive']);
    Route::post('/songs', [SongController::class, 'store'])->name('song.store');
    Route::get('/songs/{song}', [SongController::class, 'show'])->name('song.show');
    Route::get('/songs/{song}/edit', [SongController::class, 'edit']);
    Route::patch('/songs/{song}', [SongController::class, 'update'])->name('song.update');
    Route::delete('/songs/{song}', [SongController::class, 'destroy'])->name('song.destroy');
    Route::get('/songs/{song}/stream', [SongController::class, 'stream']);
    Route::get('/songs/{song}/icon', [SongController::class, 'icon']);
    Route::patch('/songs/{song}/restore', [SongController::class, 'restore']);

    Route::delete('/logout', [SessionsController::class, 'destroy']);
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create']);
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [SessionsController::class, 'create'])->name('login');
    Route::post('/login', [SessionsController::class, 'store']);
});

Route::get('/admin', function (): string {
    Gate::authorize('view-admin');

    return 'Private Admin ONLY area';
});
