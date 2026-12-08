<x-layout title="Podcast - {{ config('app.name') }}">
<div class="p-4 md:p-6 lg:p-8 space-y-10 animate-fade-in pb-32">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-3xl p-8 md:p-10 lg:p-12 border border-white/5" style="background: linear-gradient(135deg, #3b076420, #1a1a2e15)">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        <div class="relative">
            <span class="text-xs font-semibold text-purple-400 uppercase tracking-widest">{{ __('Podcast') }}</span>
            <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold text-white mt-2">{{ __('Discover Podcasts') }}</h1>
            <p class="text-zinc-400 mt-2 max-w-xl text-sm">{{ __('Listen to your favorite podcast episodes and discover new shows.') }}</p>
        </div>
    </section>

    {{-- Browse Categories --}}
    <section>
        <h2 class="text-xl font-bold text-white tracking-tight mb-4">{{ __('Browse Categories') }}</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @foreach($categories as $category)
            <a href="/genre/{{ $category['slug'] }}" class="group relative overflow-hidden rounded-2xl p-5 cursor-pointer transition-all duration-300 hover:scale-[1.02] hover:shadow-xl border border-white/5"
                 style="background: linear-gradient(135deg, {{ $category['color'] }}35, {{ $category['color'] }}10);">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="relative">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3 transition-transform duration-300 group-hover:scale-110" style="background: {{ $category['color'] }}25;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="text-white"><path d="M22 6.5H18"/><path d="M22 10.5H18"/><path opacity=".5" d="M14 19c0 1.6569-1.3431 3-3 3s-3-1.3431-3-3 1.3431-3 3-3 3 1.3431 3 3Z"/><path d="M14 18V4l6-2v14"/><path d="M4 6v14.5c0 .8284-.6716 1.5-1.5 1.5S1 21.3284 1 20.5 1.6716 19 2.5 19 4 19.6716 4 20.5V6"/><path d="M4 6c0 .8284.6716 1.5 1.5 1.5S7 6.8284 7 6 6.3284 4.5 5.5 4.5 4 5.1716 4 6Z"/></svg>
                    </div>
                    <h3 class="text-sm font-semibold text-white">{{ $category['name'] }}</h3>
                    <p class="text-xs text-zinc-500 mt-1">{{ $category['count'] ?? 0 }} {{ __('tracks') }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    {{-- Featured Episodes --}}
    @if($featuredTracks->count())
    <section>
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Featured Episodes') }}</h2>
            <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
        </div>
        <x-carousel>
            @foreach($featuredTracks->take(10) as $track)
            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                <x-track-card :track="$track" />
            </div>
            @endforeach
        </x-carousel>
    </section>
    @endif

    {{-- Recently Added --}}
    @if($recentTracks->count())
    <section>
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Recently Added') }}</h2>
            <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
        </div>
        <x-carousel>
            @foreach($recentTracks->take(10) as $track)
            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                <x-track-card :track="$track" />
            </div>
            @endforeach
        </x-carousel>
    </section>
    @endif

    {{-- Top Creators --}}
    @if($topArtists->count())
    <section>
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Top Creators') }}</h2>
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

</div>
</x-layout>