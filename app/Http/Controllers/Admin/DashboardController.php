<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Track;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'artists' => Artist::count(),
            'albums' => Album::count(),
            'tracks' => Track::count(),
            'genres' => Genre::count(),
            'users' => User::count(),
            'total_plays' => Track::sum('plays_count'),
        ];

        $recentTracks = Track::with(['artist', 'album'])->latest()->take(10)->get();
        $topTracks = Track::with(['artist', 'album'])->orderByDesc('plays_count')->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentTracks', 'topTracks'));
    }
}
