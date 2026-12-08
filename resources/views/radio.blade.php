<x-layout title="Radio - {{ config('app.name') }}">
<div class="p-4 md:p-6 lg:p-8 space-y-10 animate-fade-in pb-32">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-3xl p-8 md:p-10 lg:p-12 border border-white/5" style="background: linear-gradient(135deg, #7f1d1d20, #1a1a2e15)">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        <div class="relative">
            <span class="text-xs font-semibold text-red-400 uppercase tracking-widest">{{ __('Radio') }}</span>
            <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold text-white mt-2">{{ __('Radio Stations') }}</h1>
            <p class="text-zinc-400 mt-2 max-w-xl text-sm">{{ __('Listen to curated radio stations based on your favorite genres and moods.') }}</p>
        </div>
    </section>

    {{-- Genre Stations --}}
    @foreach($stations as $station)
        @if($station['tracks']->count())
        <section>
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background: {{ $station['genre']->color }}20;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" style="color: {{ $station['genre']->color }};">
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/>
                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" opacity=".5"/>
                            <path d="M12 9v3l1.5 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-white tracking-tight">{{ $station['genre']->name }}</h2>
                </div>
                <a href="/genre/{{ $station['genre']->slug }}" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('View all') }}</a>
            </div>
            <x-carousel>
                @foreach($station['tracks'] as $track)
                <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                    <x-track-card :track="$track" />
                </div>
                @endforeach
            </x-carousel>
        </section>
        @endif
    @endforeach

    {{-- Popular Artists --}}
    @if($topArtists->count())
    <section>
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Popular Artists') }}</h2>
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

    {{-- Trending Now --}}
    @if($trendingTracks->count())
    <section>
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Trending Now') }}</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
            @foreach($trendingTracks->take(12) as $i => $track)
                @php
                    $td = json_encode([
                        'id' => $track->id, 'title' => $track->title, 'artist' => $track->artist->name,
                        'cover' => $track->cover ?? ($track->album?->cover ?? null),
                        'file_path' => $track->file_path, 'duration' => $track->duration,
                        'duration_formatted' => $track->duration_formatted, 'is_explicit' => $track->is_explicit,
                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                    $tc = $track->cover ?? ($track->album?->cover ?? null);
                @endphp
                <div data-track='{{ $td }}' onclick="queueTrackFromCard(this)"
                    class="group flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-white/[5%] cursor-pointer transition-all duration-200">
                    <span class="text-sm font-bold text-zinc-600 w-6 text-center {{ $i < 3 ? 'text-red-400' : '' }}">{{ $i + 1 }}</span>
                    <div class="w-10 h-10 rounded-lg overflow-hidden bg-zinc-800/60 flex-shrink-0 shadow-md">
                        @if($tc)
                            <img src="{{ str_starts_with($tc, 'http') ? $tc : asset('storage/' . $tc) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-zinc-600"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate group-hover:text-red-400 transition-colors">{{ $track->title }}</p>
                        <p class="text-xs text-zinc-400 truncate">{{ $track->artist->name }}</p>
                    </div>
                    <span class="text-xs text-zinc-500 font-medium tabular-nums">{{ $track->duration_formatted }}</span>
                    <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 group-hover:bg-white/20">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" class="text-white ml-0.5"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

</div>
</x-layout>