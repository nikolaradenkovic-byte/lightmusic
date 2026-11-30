<?php

namespace App\Http\Controllers;

use App\Actions\CreateAlbum;
use App\Actions\UpdateAlbum;
use App\Http\Requests\AlbumRequest;
use App\Models\Album;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Auth::user()->albums;

        return view('albums.index', [
            'albums' => $albums,
        ]);
    }

    public function icon(Album $album)
    {
        return response($album->icon)
            ->header('Content-Type', $album->icon_mime_type)
            ->header('Content-Disposition', 'inline');
    }

    public function show(Album $album)
    {
        return view('albums.show', [
            'album' => $album,
        ]);
    }

    public function update(UpdateAlbum $action, AlbumRequest $request, Album $album)
    {
        Gate::authorize('update', [$album, Auth::user()]);

        $action->handle($request->safe()->all(), $album);

        return to_route('album.show', $album)->with('success', 'Album updated!');
    }

    public function store(CreateAlbum $action, AlbumRequest $request)
    {
        $action->handle($request->safe()->all());

        return to_route('album.index')->with('success', 'Album created!');
    }

    public function destroy(Album $album)
    {
        Gate::authorize('update', [$album, Auth::user()]);

        $album->delete();

        return to_route('album.index')->with('success', 'Album deleted!');
    }

    public function removeIcon(Album $album)
    {
        Gate::authorize('update', [$album, Auth::user()]);

        $album->update([
            'icon' => DB::raw('NULL'),
            'icon_mime_type' => null,
        ]);

        return to_route('album.show', $album)->with('success', 'Removed Featured Image.');
    }

    public function all()
    {
        return view('albums.all', [
            'albums' => Album::latest()->get(),
        ]);
    }
}
