<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function getTrack(Request $request)
    {
        $track = Track::with(['artist', 'album'])->findOrFail($request->id);

        $track->increment('plays_count');

        if ($request->user()) {
            $track->listeningHistory()->create([
                'user_id' => $request->user()->id,
                'played_at' => now(),
            ]);
        }

        return response()->json([
            'id' => $track->id,
            'title' => $track->title,
            'artist' => $track->artist->name,
            'artist_slug' => $track->artist->slug,
            'album' => $track->album?->title,
            'album_slug' => $track->album?->slug,
            'cover' => $track->cover ?? ($track->album?->cover ?? null),
            'duration' => $track->duration,
            'duration_formatted' => $track->duration_formatted,
            'is_explicit' => $track->is_explicit,
            'file_path' => $track->file_path,
        ]);
    }

    public function queue(Request $request)
    {
        $trackIds = $request->input('track_ids', []);
        $tracks = Track::with(['artist', 'album'])
            ->whereIn('id', $trackIds)
            ->get()
            ->map(fn($track) => [
                'id' => $track->id,
                'title' => $track->title,
                'artist' => $track->artist->name,
                'artist_slug' => $track->artist->slug,
                'album' => $track->album?->title,
                'album_slug' => $track->album?->slug,
                'cover' => $track->cover ?? ($track->album?->cover ?? null),
                'duration' => $track->duration,
                'duration_formatted' => $track->duration_formatted,
                'is_explicit' => $track->is_explicit,
            ]);

        return response()->json($tracks);
    }

    public function show($id)
    {
        $track = Track::with(['artist', 'album', 'genre'])->findOrFail($id);
        $related = Track::where('genre_id', $track->genre_id)
            ->where('id', '!=', $track->id)
            ->with(['artist', 'album'])
            ->inRandomOrder()
            ->take(10)
            ->get();
        $fromAlbum = $track->album?->tracks()
            ->where('id', '!=', $track->id)
            ->with('artist')
            ->orderBy('track_number')
            ->get();

        return view('track', compact('track', 'related', 'fromAlbum'));
    }

    public function related($id)
    {
        $track = Track::with(['artist', 'album'])->findOrFail($id);
        $related = Track::where('genre_id', $track->genre_id)
            ->where('id', '!=', $track->id)
            ->with(['artist', 'album'])
            ->inRandomOrder()
            ->take(10)
            ->get()
            ->map(fn($t) => [
                'id' => $t->id,
                'title' => $t->title,
                'artist' => $t->artist->name,
                'artist_slug' => $t->artist->slug,
                'album' => $t->album?->title,
                'album_slug' => $t->album?->slug,
                'cover' => $t->cover ?? ($t->album?->cover ?? null),
                'duration' => $t->duration,
                'duration_formatted' => $t->duration_formatted,
                'is_explicit' => $t->is_explicit,
            ]);

        return response()->json($related);
    }
}
