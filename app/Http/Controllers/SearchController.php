<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->input('q', ''));

        if (empty($query)) {
            return view('search', [
                'query' => '',
                'topResult' => null,
                'tracks' => collect(),
                'artists' => collect(),
                'albums' => collect(),
                'genres' => collect(),
                'playlists' => collect(),
                'totalResults' => 0,
            ]);
        }

        $tracks = Track::where('title', 'LIKE', "%{$query}%")
            ->with(['artist', 'album'])
            ->orderByDesc('plays_count')
            ->take(12)
            ->get();

        $artists = Artist::where('name', 'LIKE', "%{$query}%")
            ->orderByDesc('followers_count')
            ->take(8)
            ->get();

        $albums = Album::where('title', 'LIKE', "%{$query}%")
            ->with('artist')
            ->latest('release_date')
            ->take(8)
            ->get();

        $genres = Genre::where('name', 'LIKE', "%{$query}%")
            ->withCount('tracks')
            ->having('tracks_count', '>', 0)
            ->take(4)
            ->get();

        $playlists = Playlist::where('is_public', true)
            ->where('title', 'LIKE', "%{$query}%")
            ->with('user')
            ->latest()
            ->take(6)
            ->get();

        $topResult = null;
        if ($artists->isNotEmpty()) {
            $a = $artists->first();
            $topResult = [
                'type' => 'artist',
                'name' => $a->name,
                'slug' => $a->slug,
                'image' => $a->image ? (str_starts_with($a->image, 'http') ? $a->image : asset('storage/' . $a->image)) : null,
                'subtitle' => number_format($a->followers_count) . ' ' . __('followers'),
                'verified' => $a->verified,
            ];
        } elseif ($albums->isNotEmpty()) {
            $a = $albums->first();
            $topResult = [
                'type' => 'album',
                'name' => $a->title,
                'slug' => $a->slug,
                'image' => $a->cover ? (str_starts_with($a->cover, 'http') ? $a->cover : asset('storage/' . $a->cover)) : null,
                'subtitle' => $a->artist?->name . ' · ' . ($a->year ?? $a->type),
                'verified' => false,
            ];
        } elseif ($tracks->isNotEmpty()) {
            $t = $tracks->first();
            $topResult = [
                'type' => 'track',
                'name' => $t->title,
                'slug' => $t->slug,
                'image' => ($t->cover ?? $t->album?->cover) ? (str_starts_with($t->cover ?? $t->album->cover, 'http') ? ($t->cover ?? $t->album->cover) : asset('storage/' . ($t->cover ?? $t->album->cover))) : null,
                'subtitle' => $t->artist->name . ' · ' . $t->duration_formatted,
                'verified' => false,
                'track_data' => [
                    'id' => $t->id,
                    'title' => $t->title,
                    'artist' => $t->artist->name,
                    'cover' => $t->cover ?? ($t->album?->cover ?? null),
                    'file_path' => $t->file_path,
                    'duration' => $t->duration,
                    'duration_formatted' => $t->duration_formatted,
                    'is_explicit' => $t->is_explicit,
                ],
            ];
        }

        $totalResults = $tracks->count() + $artists->count() + $albums->count() + $genres->count() + $playlists->count();

        return view('search', compact(
            'query', 'topResult', 'tracks', 'artists', 'albums', 'genres', 'playlists', 'totalResults'
        ));
    }
}
