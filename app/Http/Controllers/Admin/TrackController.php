<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrackController extends Controller
{
    public function index()
    {
        $tracks = Track::with(['artist', 'album', 'genre'])->latest()->paginate(20);
        return view('admin.tracks.index', compact('tracks'));
    }

    public function create()
    {
        $artists = Artist::orderBy('name')->get();
        $albums = Album::orderBy('title')->get();
        $genres = Genre::orderBy('name')->get();
        return view('admin.tracks.create', compact('artists', 'albums', 'genres'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'album_id' => 'nullable|exists:albums,id',
            'artist_id' => 'required|exists:artists,id',
            'genre_id' => 'nullable|exists:genres,id',
            'duration' => 'required|integer|min:1',
            'file_path' => 'nullable|string|max:500',
            'cover' => 'nullable|string|max:500',
            'audio_file' => 'nullable|file|mimes:mp3,wav,ogg,flac,aac,m4a|max:51200',
            'cover_file' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'track_number' => 'nullable|integer|min:0',
            'is_explicit' => 'boolean',
        ]);

        $data['slug'] = \Str::slug($data['title']) . '-' . \Str::random(4);
        $data['is_available'] = true;

        if ($request->hasFile('audio_file')) {
            $data['file_path'] = $request->file('audio_file')->store('tracks', 'public');
        }

        if ($request->hasFile('cover_file')) {
            $data['cover'] = $request->file('cover_file')->store('covers/tracks', 'public');
        }

        unset($data['audio_file'], $data['cover_file']);

        Track::create($data);

        return redirect()->route('admin.tracks.index')->with('success', 'Track created successfully.');
    }

    public function edit(Track $track)
    {
        $artists = Artist::orderBy('name')->get();
        $albums = Album::orderBy('title')->get();
        $genres = Genre::orderBy('name')->get();
        return view('admin.tracks.edit', compact('track', 'artists', 'albums', 'genres'));
    }

    public function update(Request $request, Track $track)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'album_id' => 'nullable|exists:albums,id',
            'artist_id' => 'required|exists:artists,id',
            'genre_id' => 'nullable|exists:genres,id',
            'duration' => 'required|integer|min:1',
            'file_path' => 'nullable|string|max:500',
            'cover' => 'nullable|string|max:500',
            'audio_file' => 'nullable|file|mimes:mp3,wav,ogg,flac,aac,m4a|max:51200',
            'cover_file' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'track_number' => 'nullable|integer|min:0',
            'is_explicit' => 'boolean',
        ]);

        if ($request->hasFile('audio_file')) {
            if ($track->file_path && Storage::disk('public')->exists($track->file_path)) {
                Storage::disk('public')->delete($track->file_path);
            }
            $data['file_path'] = $request->file('audio_file')->store('tracks', 'public');
        }

        if ($request->hasFile('cover_file')) {
            if ($track->cover && !str_starts_with($track->cover, 'http') && Storage::disk('public')->exists($track->cover)) {
                Storage::disk('public')->delete($track->cover);
            }
            $data['cover'] = $request->file('cover_file')->store('covers/tracks', 'public');
        }

        unset($data['audio_file'], $data['cover_file']);

        $track->update($data);

        return redirect()->route('admin.tracks.index')->with('success', 'Track updated successfully.');
    }

    public function destroy(Track $track)
    {
        if ($track->file_path && Storage::disk('public')->exists($track->file_path)) {
            Storage::disk('public')->delete($track->file_path);
        }
        if ($track->cover && !str_starts_with($track->cover, 'http') && Storage::disk('public')->exists($track->cover)) {
            Storage::disk('public')->delete($track->cover);
        }

        $track->delete();
        return redirect()->route('admin.tracks.index')->with('success', 'Track deleted successfully.');
    }
}
