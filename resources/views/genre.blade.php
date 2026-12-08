<x-layout :title="$genre->name . ' - ' . config('app.name')">
<div class="p-4 md:p-6 lg:p-8 space-y-8 animate-fade-in">
    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-3xl p-6 md:p-8 lg:p-10 border border-white/5" style="background: linear-gradient(135deg, {{ $genre->color }}25, {{ $genre->color }}08)">
        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
        <div class="relative">
            <span class="text-xs font-semibold uppercase tracking-widest mb-2 block" style="color: {{ $genre->color }}">{{ __('Genre') }}</span>
            <h1 class="text-3xl md:text-5xl font-bold text-white">{{ $genre->name }}</h1>
            @if($genre->description)
            <p class="mt-3 text-zinc-400 max-w-lg text-sm">{{ $genre->description }}</p>
            @endif
        </div>
    </section>

    {{-- Top Tracks --}}
    @if($tracks->count())
    <section>
        <h2 class="text-lg font-bold mb-4 text-white">{{ __('Top Tracks') }}</h2>
        <div class="space-y-0.5">
            @foreach($tracks as $track)
            @php
            $gd = json_encode([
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
            <div class="flex items-center gap-4 px-4 py-2.5 hover:bg-zinc-800/40 transition-all group cursor-pointer rounded-xl"
                 data-track='{{ $gd }}' onclick="queueTrackFromCard(this)">
                <span class="text-sm text-zinc-600 w-8 text-center font-medium">{{ $loop->iteration }}</span>
                @php $gc = $track->cover ?? ($track->album?->cover ?? null); @endphp
                @if($gc)
                <img src="{{ str_starts_with($gc, 'http') ? $gc : asset('storage/'.$gc) }}" alt="" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                @else
                <div class="w-10 h-10 rounded-lg bg-zinc-800/60 flex items-center justify-center flex-shrink-0"><x-icon name="music-note" size="18" class="text-zinc-600" /></div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ $track->title }}</p>
                    <p class="text-xs text-zinc-400 truncate">{{ $track->artist->name }}</p>
                </div>
                <span class="text-xs text-zinc-500 font-medium">{{ $track->duration_formatted }}</span>
                <span class="text-xs text-zinc-600 font-medium">{{ number_format($track->plays_count / 1000000, 1) }}M</span>
                <div class="w-8 h-8 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all">
                    <x-icon name="play" size="16" class="text-white" />
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Albums --}}
    @if($albums->count())
    <section>
        <h2 class="text-lg font-bold mb-4 text-white">{{ __('Albums') }}</h2>
        <x-carousel>
            @foreach($albums as $album)
            <div class="w-[160px] sm:w-[180px]">
                <x-album-card :album="$album" />
            </div>
            @endforeach
        </x-carousel>
    </section>
    @endif

    {{-- Artists --}}
    @if($artists->count())
    <section>
        <h2 class="text-lg font-bold mb-4 text-white">{{ __('Artists') }}</h2>
        <x-carousel>
            @foreach($artists as $artist)
            <div class="w-[160px] sm:w-[180px]">
                <x-artist-card :artist="$artist" />
            </div>
            @endforeach
        </x-carousel>
    </section>
    @endif
</div>
</x-layout>
