<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Track;
use Illuminate\Http\Request;

class PodcastController extends Controller
{
    public function index()
    {
        $featuredTracks = Track::with(['artist', 'album'])
            ->where('is_explicit', false)
            ->orderByDesc('plays_count')
            ->take(20)
            ->get();

        $recentTracks = Track::with(['artist', 'album'])
            ->latest()
            ->take(20)
            ->get();

        $topArtists = Artist::orderByDesc('followers_count')
            ->where('verified', true)
            ->take(12)
            ->get();

        $categories = Genre::withCount('tracks')
            ->having('tracks_count', '>', 0)
            ->orderByDesc('tracks_count')
            ->take(12)
            ->get()
            ->map(fn($genre) => [
                'name' => $genre->name,
                'color' => $genre->color ?? '#ef4444',
                'icon' => 'headphones',
                'count' => $genre->tracks_count,
                'slug' => $genre->slug,
            ]);

        return view('podcast', compact(
            'featuredTracks',
            'recentTracks',
            'topArtists',
            'categories'
        ));
    }
}
