<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Genre;
use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        $likedTracks = $user->likedSongs()->with('artist', 'album', 'genre')->latest()->get();
        $likedCount = $likedTracks->count();

        $playlistCount = $user->playlists()->count();

        $totalMinutes = $likedTracks->sum('duration');
        $totalMinutesFormatted = $totalMinutes > 0 ? round($totalMinutes / 60) : 0;

        $topArtists = $likedTracks
            ->groupBy('artist_id')
            ->map(fn($tracks, $artistId) => [
                'artist' => $tracks->first()->artist,
                'count' => $tracks->count(),
                'minutes' => round($tracks->sum('duration') / 60),
            ])
            ->sortByDesc('count')
            ->take(10);

        $topGenres = $likedTracks
            ->filter(fn($t) => $t->genre)
            ->groupBy('genre_id')
            ->map(fn($tracks, $genreId) => [
                'genre' => $tracks->first()->genre,
                'count' => $tracks->count(),
            ])
            ->sortByDesc('count')
            ->take(6);

        $recentTracks = Track::with(['artist', 'album'])->latest()->take(12)->get();

        $topPlayedTracks = Track::with(['artist', 'album'])->orderByDesc('plays_count')->take(12)->get();

        $genre = Genre::inRandomOrder()->first();
        $featuredGenre = $genre ? [
            'name' => $genre->name,
            'color' => $genre->color,
            'slug' => $genre->slug,
        ] : null;

        $coverUrl = $user->cover ? asset('storage/' . $user->cover) : null;

        return view('profile', compact(
            'user', 'likedCount', 'playlistCount', 'totalMinutesFormatted',
            'topArtists', 'topGenres', 'recentTracks', 'featuredGenre', 'topPlayedTracks',
            'coverUrl'
        ));
    }

    public function edit()
    {
        $user = auth()->user();
        return view('profile-settings', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['nullable', 'string', 'max:50', 'alpha_dash', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'current_password' => 'nullable|required_with:new_password|current_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->username = $validated['username'] ?? null;
        $user->email = $validated['email'];

        if (!empty($validated['new_password'])) {
            $user->password = Hash::make($validated['new_password']);
        }

        $user->save();

        return back()->with('success', 'Impostazioni salvate.');
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $user = auth()->user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->avatar = $path;
        $user->save();

        return back()->with('success', 'Avatar aggiornato.');
    }

    public function removeAvatar()
    {
        $user = auth()->user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->avatar = null;
            $user->save();
        }

        return back()->with('success', 'Avatar rimosso.');
    }

    public function uploadCover(Request $request)
    {
        $request->validate([
            'cover' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $user = auth()->user();

        if ($user->cover) {
            Storage::disk('public')->delete($user->cover);
        }

        $path = $request->file('cover')->store('covers', 'public');
        $user->cover = $path;
        $user->save();

        return back()->with('success', 'Cover aggiornata.');
    }

    public function removeCover()
    {
        $user = auth()->user();

        if ($user->cover) {
            Storage::disk('public')->delete($user->cover);
            $user->cover = null;
            $user->save();
        }

        return back()->with('success', 'Cover rimossa.');
    }
}
