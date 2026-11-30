<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GenreController extends Controller
{
    public function index()
    {
        return view('genres.index', [
            'genres' => Genre::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:32', 'unique:genres,name'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        Genre::create(['name' => $request->name, 'description' => $request->description]);

        return to_route('genre.index');
    }

    public function destroy(Genre $genre)
    {
        $genre->delete();

        return to_route('genre.index');
    }

    public function favorite()
    {
        return view('genres.favorite', [
            'genres' => Genre::orderBy('name')->get(),
        ]);
    }

    public function updateFavorite(Genre $genre)
    {
        Auth::user()->favoriteGenres()->toggle($genre);

        return back();
    }
}
