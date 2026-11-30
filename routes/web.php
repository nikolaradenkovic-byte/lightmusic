<?php

declare(strict_types=1);

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AlbumSongController;
use App\Http\Controllers\AlbumUserController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\PlaylistSongController;
use App\Http\Controllers\PlaylistUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/songs');
// Route::get('/', fn () => view('welcome'));

Route::middleware('auth')->group(function () {
    Route::get('/songs', [SongController::class, 'index'])->name('song.index');
    Route::get('/songs/inactive', [SongController::class, 'inactive']);
    Route::get('/foryou', [SongController::class, 'recommend'])->name('song.recommend');
    Route::post('/songs', [SongController::class, 'store'])->name('song.store');
    Route::get('/songs/{song}', [SongController::class, 'show'])->name('song.show');
    Route::patch('/songs/{song}', [SongController::class, 'update'])->name('song.update');
    Route::delete('/songs/{song}', [SongController::class, 'destroy'])->name('song.destroy');
    Route::get('/songs/{song}/stream', [SongController::class, 'stream'])->name('song.stream');
    Route::get('/songs/{song}/icon', [SongController::class, 'icon'])->name('song.icon');
    Route::patch('/songs/{song}/restore', [SongController::class, 'restore']);
    Route::post('/songs/{song}/like', [SongController::class, 'like'])->name('song.like');
    Route::post('/songs/{song}/history', [SongController::class, 'history'])->name('song.history');

    Route::post('/songs/{song}/comments', [CommentController::class, 'store'])->name('comment.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comment.destroy');
    Route::get('/comments/{comment}/attachment', [CommentController::class, 'attachment'])->name('comment.attachment');

    Route::get('/profile/{user}/icon', [ProfileController::class, 'icon'])->name('profile.icon');
    Route::delete('/profile/{user}/icon', [ProfileController::class, 'removeicon'])->name('profile.removeicon');
    Route::patch('/profile/{user}/artist', [ProfileController::class, 'artist'])->name('profile.artist');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/edit', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/playlists', [PlaylistController::class, 'index'])->name('playlist.index');
    Route::get('/playlists/{playlist}', [PlaylistController::class, 'show'])->name('playlist.show');
    Route::get('/playlists/{playlist}/edit', [PlaylistController::class, 'edit'])->name('playlist.edit');
    Route::get('/playlists/{playlist}/icon', [PlaylistController::class, 'icon'])->name('playlist.icon');
    Route::patch('/playlists/{playlist}', [PlaylistController::class, 'update'])->name('playlist.update');
    Route::post('/playlists', [PlaylistController::class, 'store'])->name('playlist.store');
    Route::delete('/playlists/{playlist}', [PlaylistController::class, 'destroy'])->name('playlist.destroy');
    Route::delete('/playlists/{playlist}/removeIcon', [PlaylistController::class, 'removeIcon'])->name('playlist.removeIcon');

    Route::post('/playlists/{playlist}/songs', [PlaylistSongController::class, 'store'])->name('playlist.song.store');
    Route::patch('/playlists/{playlist}/songs/{song}/reorder', [PlaylistSongController::class, 'reorder'])->name('playlist.song.reorder');
    Route::delete('/playlists/{playlist}/songs/{song}', [PlaylistSongController::class, 'destroy'])->scopeBindings()->name('playlist.song.destroy');

    Route::post('/playlists/{playlist}/users', [PlaylistUserController::class, 'store'])->name('playlist.user.store');
    Route::delete('/playlists/{playlist}/users/{user}', [PlaylistUserController::class, 'destroy'])->scopeBindings()->name('playlist.user.destroy');

    Route::get('/albums', [AlbumController::class, 'index'])->name('album.index');
    Route::get('/albums/all', [AlbumController::class, 'all'])->name('album.all');
    Route::get('/albums/{album}', [AlbumController::class, 'show'])->name('album.show');
    Route::get('/albums/{album}/edit', [AlbumController::class, 'edit'])->name('album.edit');
    Route::get('/albums/{album}/icon', [AlbumController::class, 'icon'])->name('album.icon');
    Route::patch('/albus/{album}', [AlbumController::class, 'update'])->name('album.update');
    Route::post('/albums', [AlbumController::class, 'store'])->name('album.store');
    Route::delete('/albums/{album}', [AlbumController::class, 'destroy'])->name('album.destroy');
    Route::delete('/albums/{album}/removeIcon', [AlbumController::class, 'removeIcon'])->name('album.removeIcon');

    Route::post('/albums/{album}/songs', [AlbumSongController::class, 'store'])->name('album.song.store');
    Route::patch('/albums/{album}/songs/{song}/reorder', [AlbumSongController::class, 'reorder'])->name('album.song.reorder');
    Route::delete('/albums/{album}/songs/{song}', [AlbumSongController::class, 'destroy'])->scopeBindings()->name('album.song.destroy');

    Route::post('/albums/{album}/users', [AlbumUserController::class, 'store'])->name('album.user.store');
    Route::delete('/albums/{album}/users/{user}', [AlbumUserController::class, 'destroy'])->scopeBindings()->name('album.user.destroy');

    Route::get('/genres/favorite', [GenreController::class, 'favorite'])->name('genres.favorite');
    Route::post('/genres/favorite/{genre}', [GenreController::class, 'updateFavorite'])->name('genres.favorite.update');

    Route::get('/artists/{user}', [UserController::class, 'show'])->name('artist.show');
    Route::post('/artists/{user}/follow', [UserController::class, 'follow'])->name('artist.follow');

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
