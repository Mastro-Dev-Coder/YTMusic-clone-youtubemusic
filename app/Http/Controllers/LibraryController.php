<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index()
    {
        $playlists = Playlist::where('user_id', auth()->id())->with('tracks')->latest()->get();
        $likedSongs = auth()->user()->likedSongs()->with(['artist', 'album'])->get();

        return view('library', compact('playlists', 'likedSongs'));
    }

    public function playlist(Playlist $playlist)
    {
        $playlist->load(['tracks' => function ($q) {
            $q->with(['artist', 'album'])->orderByPivot('position');
        }]);

        return view('playlist', compact('playlist'));
    }

    public function storePlaylist(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $playlist = Playlist::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'slug' => \Str::slug($request->title) . '-' . uniqid(),
            'description' => $request->input('description'),
        ]);

        return redirect()->route('library.playlist', $playlist);
    }

    public function addToPlaylist(Request $request)
    {
        $request->validate([
            'playlist_id' => 'required|exists:playlists,id',
            'track_id' => 'required|exists:tracks,id',
        ]);

        $playlist = Playlist::where('user_id', auth()->id())->findOrFail($request->playlist_id);

        if (!$playlist->tracks()->where('track_id', $request->track_id)->exists()) {
            $playlist->tracks()->attach($request->track_id, [
                'position' => $playlist->tracks()->count(),
            ]);
            $playlist->increment('tracks_count');
        }

        return response()->json(['success' => true]);
    }

    public function removeFromPlaylist(Request $request)
    {
        $playlist = Playlist::where('user_id', auth()->id())->findOrFail($request->playlist_id);

        $playlist->tracks()->detach($request->track_id);
        $playlist->decrement('tracks_count');

        return response()->json(['success' => true]);
    }

    public function likeTrack(Request $request)
    {
        $user = auth()->user();
        $trackId = $request->track_id;

        $exists = $user->likedSongs()->where('track_id', $trackId)->exists();

        if ($exists) {
            $user->likedSongs()->detach($trackId);
            return response()->json(['liked' => false]);
        }

        $user->likedSongs()->attach($trackId);
        return response()->json(['liked' => true]);
    }

    public function checkLike(Request $request)
    {
        $user = auth()->user();
        $liked = $user->likedSongs()->where('track_id', $request->track_id)->exists();
        return response()->json(['liked' => $liked]);
    }

    public function likedSongs()
    {
        $likedSongs = auth()->user()->likedSongs()->with(['artist', 'album'])->get();

        return view('liked', compact('likedSongs'));
    }

    public function saveAlbum(Request $request)
    {
        $user = auth()->user();
        $albumId = $request->album_id;

        $exists = $user->savedAlbums()->where('album_id', $albumId)->exists();

        if ($exists) {
            $user->savedAlbums()->detach($albumId);
            return response()->json(['saved' => false]);
        }

        $user->savedAlbums()->attach($albumId);
        return response()->json(['saved' => true]);
    }

    public function checkSavedAlbum(Request $request)
    {
        $user = auth()->user();
        $saved = $user->savedAlbums()->where('album_id', $request->album_id)->exists();
        return response()->json(['saved' => $saved]);
    }

    public function followArtist(Request $request)
    {
        $user = auth()->user();
        $artistId = $request->artist_id;

        $exists = $user->followedArtists()->where('artist_id', $artistId)->exists();

        if ($exists) {
            $user->followedArtists()->detach($artistId);
            Artist::where('id', $artistId)->decrement('followers_count');
            return response()->json(['followed' => false]);
        }

        $user->followedArtists()->attach($artistId);
        Artist::where('id', $artistId)->increment('followers_count');
        return response()->json(['followed' => true]);
    }

    public function checkFollowedArtist(Request $request)
    {
        $user = auth()->user();
        $followed = $user->followedArtists()->where('artist_id', $request->artist_id)->exists();
        return response()->json(['followed' => $followed]);
    }
}
