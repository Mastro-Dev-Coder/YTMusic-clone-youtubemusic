<?php

use Illuminate\Support\Facades\Route;

// Installer
Route::get('/installer', [\App\Http\Controllers\InstallerController::class, 'index'])->name('installer.index');
Route::get('/installer/check', [\App\Http\Controllers\InstallerController::class, 'check'])->name('installer.check');
Route::get('/installer/configure', [\App\Http\Controllers\InstallerController::class, 'configure'])->name('installer.configure');
Route::post('/installer/install', [\App\Http\Controllers\InstallerController::class, 'install'])->name('installer.install');

// Language
Route::get('/language/{locale}', [\App\Http\Controllers\LanguageController::class, 'switch'])->name('language.switch');

// Auth
Route::get('/login', [\App\Http\Controllers\Auth\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\AuthController::class, 'login']);
Route::get('/register', [\App\Http\Controllers\Auth\AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\AuthController::class, 'register']);
Route::post('/logout', [\App\Http\Controllers\Auth\AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Main routes
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/browse', [\App\Http\Controllers\HomeController::class, 'browse'])->name('browse');
Route::get('/genre/{genre}', [\App\Http\Controllers\HomeController::class, 'genre'])->name('genre');
Route::get('/artist/{artist}', [\App\Http\Controllers\HomeController::class, 'artist'])->name('artist');
Route::get('/album/{album}', [\App\Http\Controllers\HomeController::class, 'album'])->name('album');

// Search
Route::get('/search', [\App\Http\Controllers\SearchController::class, 'index'])->name('search');

// Podcast & Radio
Route::get('/podcast', [\App\Http\Controllers\PodcastController::class, 'index'])->name('podcast');
Route::get('/radio', [\App\Http\Controllers\RadioController::class, 'index'])->name('radio');

// Track detail view
Route::get('/track/{id}', [\App\Http\Controllers\PlayerController::class, 'show'])->name('track');

// Player API
Route::post('/api/player/track', [\App\Http\Controllers\PlayerController::class, 'getTrack'])->name('api.player.track');
Route::post('/api/player/queue', [\App\Http\Controllers\PlayerController::class, 'queue'])->name('api.player.queue');
Route::get('/api/player/related/{id}', [\App\Http\Controllers\PlayerController::class, 'related'])->name('api.player.related');

// Library
Route::middleware('auth')->prefix('library')->name('library.')->group(function () {
    Route::get('/', [\App\Http\Controllers\LibraryController::class, 'index'])->name('index');
    Route::get('/liked', [\App\Http\Controllers\LibraryController::class, 'likedSongs'])->name('liked');
    Route::get('/playlist/{playlist}', [\App\Http\Controllers\LibraryController::class, 'playlist'])->name('playlist');
    Route::post('/playlist', [\App\Http\Controllers\LibraryController::class, 'storePlaylist'])->name('playlist.store');
    Route::post('/playlist/add', [\App\Http\Controllers\LibraryController::class, 'addToPlaylist'])->name('playlist.add');
    Route::post('/playlist/remove', [\App\Http\Controllers\LibraryController::class, 'removeFromPlaylist'])->name('playlist.remove');
    Route::post('/like', [\App\Http\Controllers\LibraryController::class, 'likeTrack'])->name('like');
    Route::post('/check', [\App\Http\Controllers\LibraryController::class, 'checkLike'])->name('check');
    Route::post('/album/save', [\App\Http\Controllers\LibraryController::class, 'saveAlbum'])->name('album.save');
    Route::post('/album/check', [\App\Http\Controllers\LibraryController::class, 'checkSavedAlbum'])->name('album.check');
    Route::post('/artist/follow', [\App\Http\Controllers\LibraryController::class, 'followArtist'])->name('artist.follow');
    Route::post('/artist/check', [\App\Http\Controllers\LibraryController::class, 'checkFollowedArtist'])->name('artist.check');
});

// Profile
Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ProfileController::class, 'show'])->name('show');
    Route::get('/settings', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('edit');
    Route::put('/settings', [\App\Http\Controllers\ProfileController::class, 'update'])->name('update');
    Route::post('/avatar', [\App\Http\Controllers\ProfileController::class, 'uploadAvatar'])->name('avatar.upload');
    Route::delete('/avatar', [\App\Http\Controllers\ProfileController::class, 'removeAvatar'])->name('avatar.remove');
    Route::post('/cover', [\App\Http\Controllers\ProfileController::class, 'uploadCover'])->name('cover.upload');
    Route::delete('/cover', [\App\Http\Controllers\ProfileController::class, 'removeCover'])->name('cover.remove');
});

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('artists', \App\Http\Controllers\Admin\ArtistController::class);
    Route::resource('albums', \App\Http\Controllers\Admin\AlbumController::class);
    Route::resource('tracks', \App\Http\Controllers\Admin\TrackController::class);
    Route::resource('genres', \App\Http\Controllers\Admin\GenreController::class);

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/general', [\App\Http\Controllers\Admin\SettingsController::class, 'general'])->name('general');
        Route::get('/seo', [\App\Http\Controllers\Admin\SettingsController::class, 'seo'])->name('seo');
        Route::get('/branding', [\App\Http\Controllers\Admin\SettingsController::class, 'branding'])->name('branding');
        Route::get('/features', [\App\Http\Controllers\Admin\SettingsController::class, 'features'])->name('features');
        Route::post('/', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('update');
        Route::post('/branding/logo', [\App\Http\Controllers\Admin\SettingsController::class, 'uploadLogo'])->name('branding.logo');
        Route::post('/branding/favicon', [\App\Http\Controllers\Admin\SettingsController::class, 'uploadFavicon'])->name('branding.favicon');
        Route::get('/branding/logo/remove', [\App\Http\Controllers\Admin\SettingsController::class, 'removeLogo'])->name('branding.logo.remove');
        Route::get('/branding/favicon/remove', [\App\Http\Controllers\Admin\SettingsController::class, 'removeFavicon'])->name('branding.favicon.remove');
    });
});
