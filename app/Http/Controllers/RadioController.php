<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Genre;
use App\Models\Track;
use Illuminate\Http\Request;

class RadioController extends Controller
{
    public function index()
    {
        $genres = Genre::withCount('tracks')
            ->having('tracks_count', '>', 0)
            ->orderByDesc('tracks_count')
            ->get();

        $stations = $genres->map(function ($genre) {
            $tracks = Track::where('genre_id', $genre->id)
                ->with(['artist', 'album'])
                ->orderByDesc('plays_count')
                ->take(10)
                ->get();

            return [
                'genre' => $genre,
                'tracks' => $tracks,
            ];
        });

        $topArtists = Artist::orderByDesc('followers_count')
            ->where('verified', true)
            ->take(12)
            ->get();

        $trendingTracks = Track::with(['artist', 'album'])
            ->orderByDesc('plays_count')
            ->take(20)
            ->get();

        return view('radio', compact(
            'genres',
            'stations',
            'topArtists',
            'trendingTracks'
        ));
    }
}
