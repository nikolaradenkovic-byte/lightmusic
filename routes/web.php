<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SongController;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/songs');
// Route::get('/', fn () => view('welcome'));

Route::middleware('auth')->group(function () {
    Route::get('/songs', [SongController::class, 'index'])->name('song.index');
    Route::get('/songs/inactive', [SongController::class, 'inactive']);
    Route::post('/songs', [SongController::class, 'store'])->name('song.store');
    Route::get('/songs/{song}', [SongController::class, 'show'])->name('song.show');
    Route::patch('/songs/{song}', [SongController::class, 'update'])->name('song.update');
    Route::delete('/songs/{song}', [SongController::class, 'destroy'])->name('song.destroy');
    Route::get('/songs/{song}/stream', [SongController::class, 'stream'])->name('song.stream');
    Route::get('/songs/{song}/icon', [SongController::class, 'icon'])->name('song.icon');
    Route::patch('/songs/{song}/restore', [SongController::class, 'restore']);
    Route::post('/songs/{song}/like', [SongController::class, 'like'])->name('song.like');

    Route::post('/songs/{song}/comments', [CommentController::class, 'store'])->name('comment.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comment.destroy');
    Route::get('/comments/{comment}/attachment', [CommentController::class, 'attachment'])->name('comment.attachment');

    Route::get('/profile/{user}/icon', [ProfileController::class, 'icon'])->name('profile.icon');
    Route::delete('/profile/{user}/icon', [ProfileController::class, 'removeicon'])->name('profile.removeicon');
    Route::patch('/profile/{user}/artist', [ProfileController::class, 'artist'])->name('profile.artist');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/edit', [ProfileController::class, 'update'])->name('profile.update');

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

Route::middleware(['auth', 'can:view-admin'])->group(function () {
    Route::get('/genres', [GenreController::class, 'index'])->name('genre.index');
    Route::post('/genres', [GenreController::class, 'store'])->name('genre.store');
    Route::delete('/genres/{genre}', [GenreController::class, 'destroy'])->name('genre.destroy');
});
