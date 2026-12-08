<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth');

Route::get('/tracks', function () {
    return \App\Models\Track::with(['artist', 'album'])->orderByDesc('plays_count')->take(50)->get();
});

Route::get('/artists', function () {
    return \App\Models\Artist::orderByDesc('followers_count')->take(20)->get();
});

Route::get('/search/{query}', function ($query) {
    $artists = \App\Models\Artist::where('name', 'LIKE', "%{$query}%")->take(5)->get();
    $tracks = \App\Models\Track::where('title', 'LIKE', "%{$query}%")->with(['artist', 'album'])->take(10)->get();
    $albums = \App\Models\Album::where('title', 'LIKE', "%{$query}%")->with('artist')->take(5)->get();

    return compact('artists', 'tracks', 'albums');
});
