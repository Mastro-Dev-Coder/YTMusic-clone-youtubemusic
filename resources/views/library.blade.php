<x-layout title="Library - {{ config('app.name') }}">
<div class="p-4 md:p-6 lg:p-8 space-y-8 animate-fade-in">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-white">{{ __('Your Library') }}</h1>
        <p class="text-zinc-400 text-sm mt-1">{{ $playlists->count() + ($likedSongs->count() ? 1 : 0) }} {{ __('items') }}</p>
    </div>

    {{-- Tabs --}}
    <div class="flex gap-2" id="lib-tabs">
        <button onclick="switchLibTab('all', this)" class="px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 bg-white text-black">{{ __('All') }}</button>
        <button onclick="switchLibTab('playlists', this)" class="px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 bg-zinc-800/50 text-zinc-400 hover:text-white hover:bg-zinc-800/70">{{ __('Playlists') }}</button>
        <button onclick="switchLibTab('liked', this)" class="px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 bg-zinc-800/50 text-zinc-400 hover:text-white hover:bg-zinc-800/70">{{ __('Liked Songs') }}</button>
    </div>

    {{-- Liked Songs section --}}
    <section data-lib-tab="all liked" data-lib-section>
        @if($likedSongs->count())
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-purple-900/30 via-red-900/15 to-zinc-900/40 p-5 border border-purple-500/10">
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-white">{{ __('Liked Songs') }}</h2>
                        <p class="text-sm text-zinc-400">{{ $likedSongs->count() }} {{ __('tracks') }}</p>
                    </div>
                    <a href="/liked" class="text-xs font-medium text-zinc-400 hover:text-white transition-colors flex items-center gap-1 group">
                        {{ __('View all') }}
                        <x-icon name="alt-arrow-right" size="14" class="group-hover:translate-x-0.5 transition-transform" />
                    </a>
                </div>
                <div class="space-y-0.5">
                    @foreach($likedSongs->take(5) as $track)
                    @php
                    $ld = json_encode([
                        'id' => $track->id,
                        'title' => $track->title,
                        'artist' => $track->artist->name,
                        'cover' => $track->cover ?? ($track->album?->cover ?? null),
                        'file_path' => $track->file_path,
                        'duration' => $track->duration,
                        'duration_formatted' => $track->duration_formatted,
                        'is_explicit' => $track->is_explicit,
                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                    @endphp
                    <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition-all cursor-pointer group"
                         data-track='{{ $ld }}' onclick="queueTrackFromCard(this)">
                        @php $lc = $track->cover ?? ($track->album?->cover ?? null); @endphp
                        @if($lc)
                        <img src="{{ str_starts_with($lc, 'http') ? $lc : asset('storage/'.$lc) }}" alt="" class="w-9 h-9 rounded-lg object-cover">
                        @else
                        <div class="w-9 h-9 rounded-lg bg-zinc-800/60 flex items-center justify-center flex-shrink-0"><x-icon name="music-note" size="16" class="text-zinc-600" /></div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-white truncate">{{ $track->title }}</p>
                            <p class="text-xs text-zinc-400 truncate">{{ $track->artist->name }}</p>
                        </div>
                        <span class="text-xs text-zinc-500 font-medium">{{ $track->duration_formatted }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @else
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="w-12 h-12 bg-zinc-800/40 rounded-xl flex items-center justify-center mb-3">
                <x-icon name="heart" size="24" class="text-zinc-600" />
            </div>
            <h3 class="text-sm font-bold text-zinc-300 mb-1">{{ __('No liked songs yet') }}</h3>
            <p class="text-xs text-zinc-500">{{ __('Like songs to add them here.') }}</p>
        </div>
        @endif
    </section>

    {{-- Playlists section --}}
    <section data-lib-tab="all playlists" data-lib-section>
        <h2 class="text-lg font-bold mb-4 text-white">{{ __('Playlists') }}</h2>
        @if($playlists->count())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
            @foreach($playlists as $playlist)
            <a href="/playlist/{{ $playlist->slug }}" class="group relative bg-zinc-900/30 hover:bg-zinc-800/40 rounded-2xl p-4 transition-all duration-200 card-hover">
                <div class="aspect-square bg-zinc-800/50 rounded-xl mb-3 flex items-center justify-center overflow-hidden">
                    <x-icon name="music-note" size="32" class="text-zinc-600" />
                </div>
                <h3 class="text-sm font-semibold text-white truncate">{{ $playlist->name }}</h3>
                <p class="text-xs text-zinc-400 mt-0.5">{{ $playlist->tracks_count }} {{ __('tracks') }}</p>
            </a>
            @endforeach
            <button class="group relative bg-zinc-900/20 hover:bg-zinc-800/30 rounded-2xl p-4 transition-all duration-200 card-hover border border-dashed border-zinc-700/30 hover:border-zinc-600/50">
                <div class="aspect-square bg-zinc-800/30 rounded-xl mb-3 flex items-center justify-center">
                    <x-icon name="add-circle" size="32" class="text-zinc-600 group-hover:text-zinc-400 transition-colors" />
                </div>
                <h3 class="text-sm font-semibold text-zinc-400 group-hover:text-white transition-colors">{{ __('New Playlist') }}</h3>
            </button>
        </div>
        @else
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="w-12 h-12 bg-zinc-800/40 rounded-xl flex items-center justify-center mb-3">
                <x-icon name="music-library-2" size="24" class="text-zinc-600" />
            </div>
            <h3 class="text-sm font-bold text-zinc-300 mb-1">{{ __('No playlists yet') }}</h3>
            <p class="text-xs text-zinc-500">{{ __('Create your first playlist to organize your music.') }}</p>
        </div>
        @endif
    </section>
</div>

<script>
function switchLibTab(tab, btn) {
    var tabs = document.getElementById('lib-tabs');
    tabs.querySelectorAll('button').forEach(function(b) {
        b.className = 'px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 bg-zinc-800/50 text-zinc-400 hover:text-white hover:bg-zinc-800/70';
    });
    btn.className = 'px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 bg-white text-black';

    document.querySelectorAll('[data-lib-section]').forEach(function(s) {
        var shown = s.getAttribute('data-lib-tab').split(' ').indexOf(tab) !== -1;
        s.style.display = shown ? '' : 'none';
    });
}
</script>
</x-layout>
