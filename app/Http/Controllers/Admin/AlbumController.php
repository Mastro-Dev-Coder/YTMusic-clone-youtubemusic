<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::with(['artist', 'genre'])->withCount('tracks')->latest()->paginate(20);
        return view('admin.albums.index', compact('albums'));
    }

    public function create()
    {
        $artists = Artist::orderBy('name')->get();
        $genres = Genre::orderBy('name')->get();
        return view('admin.albums.create', compact('artists', 'genres'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'artist_id' => 'required|exists:artists,id',
            'genre_id' => 'nullable|exists:genres,id',
            'cover' => 'nullable|string|max:500',
            'release_date' => 'nullable|date',
            'type' => 'required|in:album,single,ep,compilation',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
        ]);

        $data['slug'] = \Str::slug($data['title']) . '-' . \Str::random(4);

        Album::create($data);

        return redirect()->route('admin.albums.index')->with('success', 'Album created successfully.');
    }

    public function edit(Album $album)
    {
        $artists = Artist::orderBy('name')->get();
        $genres = Genre::orderBy('name')->get();
        return view('admin.albums.edit', compact('album', 'artists', 'genres'));
    }

    public function update(Request $request, Album $album)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'artist_id' => 'required|exists:artists,id',
            'genre_id' => 'nullable|exists:genres,id',
            'cover' => 'nullable|string|max:500',
            'release_date' => 'nullable|date',
            'type' => 'required|in:album,single,ep,compilation',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
        ]);

        $album->update($data);

        return redirect()->route('admin.albums.index')->with('success', 'Album updated successfully.');
    }

    public function destroy(Album $album)
    {
        $album->delete();
        return redirect()->route('admin.albums.index')->with('success', 'Album deleted successfully.');
    }
}
