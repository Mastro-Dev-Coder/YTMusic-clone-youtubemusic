<x-layout title="{{ __('Explore') }} - {{ config('app.name') }}">
<div class="p-4 md:p-6 lg:p-8 space-y-10 animate-fade-in pb-32">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-3xl p-8 md:p-10 lg:p-12 border border-white/5" style="background: linear-gradient(135deg, #1a1a2e20, #16213e15)">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        <div class="relative">
            <span class="text-xs font-semibold text-zinc-400 uppercase tracking-widest">{{ __('Discover') }}</span>
            <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold text-white mt-2">{{ __('Explore Music') }}</h1>
            <p class="text-zinc-400 mt-2 max-w-xl text-sm">{{ __('Discover new tracks, albums, and artists curated for you.') }}</p>
        </div>
    </section>

    {{-- Moods & Genres --}}
    <section>
        <h2 class="text-xl font-bold text-white tracking-tight mb-4">{{ __('Moods & Genres') }}</h2>
        <div class="flex flex-wrap gap-2">
            @foreach($genres as $genre)
            <a href="/genre/{{ $genre->slug }}"
               class="group relative flex items-center gap-2.5 px-5 py-2.5 rounded-full text-sm font-semibold text-white transition-all duration-300 hover:scale-105 border border-white/10 hover:border-white/20 overflow-hidden"
               style="background: linear-gradient(135deg, {{ $genre->color }}25, {{ $genre->color }}10);">
                <span class="w-2 h-2 rounded-full transition-transform duration-300 group-hover:scale-125" style="background: {{ $genre->color }};"></span>
                {{ $genre->name }}
            </a>
            @endforeach
        </div>
    </section>

    {{-- Recently Added --}}
    @if($recentTracks->count())
    <section>
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Recently Added') }}</h2>
            <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
        </div>
        <x-carousel>
            @foreach($recentTracks as $track)
            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                <x-track-card :track="$track" />
            </div>
            @endforeach
        </x-carousel>
    </section>
    @endif

    {{-- Charts --}}
    @if($trendingTracks->count())
    <section>
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Charts') }}</h2>
            <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
        </div>
        <x-carousel>
            @foreach($trendingTracks as $track)
            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                <x-track-card :track="$track" />
            </div>
            @endforeach
        </x-carousel>
    </section>
    @endif

    {{-- Top Artists --}}
    @if($topArtists->count())
    <section>
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Top Artists') }}</h2>
            <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
        </div>
        <x-carousel>
            @foreach($topArtists as $artist)
            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                <x-artist-card :artist="$artist" />
            </div>
            @endforeach
        </x-carousel>
    </section>
    @endif

    {{-- New Albums --}}
    @if($newAlbums->count())
    <section>
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">{{ __('New Albums') }}</h2>
            <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
        </div>
        <x-carousel>
            @foreach($newAlbums as $album)
            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                <x-album-card :album="$album" />
            </div>
            @endforeach
        </x-carousel>
    </section>
    @endif

    {{-- New Singles --}}
    @if($newSingles->count())
    <section>
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">{{ __('New Singles') }}</h2>
            <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
        </div>
        <x-carousel>
            @foreach($newSingles as $album)
            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                <x-album-card :album="$album" />
            </div>
            @endforeach
        </x-carousel>
    </section>
    @endif

    {{-- New EPs --}}
    @if($eps->count())
    <section>
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">{{ __('New EPs') }}</h2>
            <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
        </div>
        <x-carousel>
            @foreach($eps as $album)
            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                <x-album-card :album="$album" />
            </div>
            @endforeach
        </x-carousel>
    </section>
    @endif
</div>
</x-layout>