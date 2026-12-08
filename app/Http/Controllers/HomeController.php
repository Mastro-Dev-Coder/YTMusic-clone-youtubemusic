<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $recentTracks = Track::with(['artist', 'album'])->latest()->take(16)->get();
        $topTracks = Track::with(['artist', 'album'])->orderByDesc('plays_count')->take(16)->get();
        $newAlbums = Album::with(['artist', 'genre'])->latest('release_date')->take(16)->get();
        $topArtists = Artist::orderByDesc('followers_count')->take(20)->get();
        $genres = Genre::all();

        $trendingTracks = Track::with(['artist', 'album'])->orderByDesc('plays_count')->take(20)->get();
        $newSingles = Album::with(['artist'])->where('type', 'single')->latest('release_date')->take(10)->get();
        $newEps = Album::with(['artist'])->where('type', 'ep')->latest('release_date')->take(10)->get();
        $publicPlaylists = Playlist::with('user')->where('is_public', true)->latest()->take(10)->get();
        $featuredArtists = Artist::where('verified', true)->orderByDesc('followers_count')->take(10)->get();
        $suggestedAlbums = Album::with(['artist'])->inRandomOrder()->take(12)->get();

        $topGenres = Genre::withCount('tracks')
            ->having('tracks_count', '>', 0)
            ->orderByDesc('tracks_count')
            ->take(5)
            ->get();

        $genreIds = $topGenres->pluck('id');
        $genreTracks = Track::whereIn('genre_id', $genreIds)
            ->with('artist')
            ->orderByDesc('plays_count')
            ->get()
            ->groupBy('genre_id')
            ->map(fn($t) => $t->take(10));

        $hour = now()->hour;
        if ($hour < 6) $greeting = 'Buonanotte';
        elseif ($hour < 12) $greeting = 'Buongiorno';
        elseif ($hour < 18) $greeting = 'Buon pomeriggio';
        else $greeting = 'Buonasera';

        return view('home', compact(
            'recentTracks', 'topTracks', 'newAlbums', 'topArtists', 'genres',
            'trendingTracks', 'newSingles', 'newEps', 'publicPlaylists',
            'featuredArtists', 'suggestedAlbums', 'topGenres', 'genreTracks', 'greeting'
        ));
    }

    public function browse()
    {
        $genres = Genre::all();
        $topArtists = Artist::orderByDesc('followers_count')->take(20)->get();
        $newAlbums = Album::with(['artist', 'genre'])->latest('release_date')->take(16)->get();
        $trendingTracks = Track::with(['artist', 'album'])->orderByDesc('plays_count')->take(20)->get();
        $recentTracks = Track::with(['artist', 'album'])->latest()->take(20)->get();
        $topTracks = Track::with(['artist', 'album'])->orderByDesc('plays_count')->take(20)->get();
        $newSingles = Album::with(['artist'])->where('type', 'single')->latest('release_date')->take(12)->get();
        $eps = Album::with(['artist'])->where('type', 'ep')->latest('release_date')->take(12)->get();

        return view('browse', compact('genres', 'topArtists', 'newAlbums', 'trendingTracks', 'recentTracks', 'topTracks', 'newSingles', 'eps'));
    }

    public function genre(Genre $genre)
    {
        $tracks = Track::where('genre_id', $genre->id)->with(['artist', 'album'])->orderByDesc('plays_count')->take(30)->get();
        $albums = Album::where('genre_id', $genre->id)->with(['artist'])->latest('release_date')->take(12)->get();
        $artists = Artist::whereHas('tracks', fn($q) => $q->where('genre_id', $genre->id))->orderByDesc('followers_count')->take(10)->get();

        return view('genre', compact('genre', 'tracks', 'albums', 'artists'));
    }

    public function artist(Artist $artist)
    {
        $artist->load(['albums' => function ($q) {
            $q->with('genre')->latest('release_date');
        }]);

        $topTracks = $artist->tracks()->with('album')->orderByDesc('plays_count')->take(10)->get();
        $albums = $artist->albums()->with('genre')->latest('release_date')->get();

        return view('artist', compact('artist', 'topTracks', 'albums'));
    }

    public function album(Album $album)
    {
        $album->load(['artist', 'genre', 'tracks' => function ($q) {
            $q->with('artist')->orderBy('track_number');
        }]);

        return view('album', compact('album'));
    }
}
