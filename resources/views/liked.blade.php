<x-layout title="{{ __('Liked Songs') }} - {{ config('app.name') }}">
<div class="p-4 md:p-6 lg:p-8 space-y-8 animate-fade-in pb-32">
    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-3xl p-8 md:p-10 lg:p-12 border border-white/5" style="background: linear-gradient(135deg, #3b076420, #1a1a2e15)">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        <div class="relative flex items-end gap-6">
            <div class="w-20 h-20 md:w-28 md:h-28 rounded-2xl bg-gradient-to-br from-purple-500 to-red-500 flex items-center justify-center shadow-2xl ring-2 ring-white/10 flex-shrink-0">
                <x-icon name="heart" size="32" class="text-white" />
            </div>
            <div class="pb-1">
                <span class="text-xs font-semibold text-purple-400 uppercase tracking-widest">{{ __('Collection') }}</span>
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold mt-1 text-white">{{ __('Liked Songs') }}</h1>
                <p class="mt-2 text-sm text-zinc-400">{{ $likedSongs->count() }} {{ __('tracks') }}</p>
            </div>
        </div>
    </section>

    {{-- Play All --}}
    @if($likedSongs->count())
    <div class="flex items-center gap-4">
        <button data-tracks='{{ json_encode($likedSongs->map(fn($t) => [
            'id' => $t->id,
            'title' => $t->title,
            'artist' => $t->artist->name,
            'cover' => $t->cover ?? ($t->album?->cover ?? null),
            'file_path' => $t->file_path,
            'duration' => $t->duration,
            'duration_formatted' => $t->duration_formatted,
            'is_explicit' => $t->is_explicit,
        ])->values(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) }}'
            onclick="window.playAll(this)"
            class="flex items-center gap-2.5 bg-white text-black px-7 py-2.5 rounded-full font-semibold transition-all duration-200 hover:scale-[1.02] active:scale-[0.98] shadow-lg">
            <x-icon name="music-note" size="20" class="text-black" />
            {{ __('Play All') }}
        </button>
    </div>

    {{-- Track List --}}
    <section>
        <div class="space-y-0.5">
            <div class="flex items-center gap-4 px-4 py-2 text-[11px] text-zinc-500 font-semibold uppercase tracking-wider">
                <span class="w-8 text-center">{{ __('#') }}</span>
                <span class="flex-1">{{ __('Title') }}</span>
                <span class="w-32 hidden md:block">{{ __('Album') }}</span>
                <span class="w-16 text-right flex items-center justify-end gap-1"><x-icon name="clock" size="12" /></span>
            </div>
            @foreach($likedSongs as $track)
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
            <div class="flex items-center gap-4 px-4 py-2.5 hover:bg-zinc-800/40 transition-all group cursor-pointer rounded-xl"
                 data-track='{{ $ld }}' onclick="queueTrackFromCard(this)">
                <span class="text-sm text-zinc-600 w-8 text-center font-medium group-hover:hidden">{{ $loop->iteration }}</span>
                <div class="hidden group-hover:flex w-8 justify-center"><x-icon name="play" size="14" class="text-white" /></div>
                @php $lc = $track->cover ?? ($track->album?->cover ?? null); @endphp
                @if($lc)
                <img src="{{ str_starts_with($lc, 'http') ? $lc : asset('storage/'.$lc) }}" alt="" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                @else
                <div class="w-10 h-10 rounded-lg bg-zinc-800/60 flex items-center justify-center flex-shrink-0"><x-icon name="music-note" size="18" class="text-zinc-600" /></div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ $track->title }}</p>
                    <a href="/artist/{{ $track->artist->slug }}" class="text-xs text-zinc-400 hover:text-white transition-colors truncate">{{ $track->artist->name }}</a>
                </div>
                <a href="/album/{{ $track->album->slug ?? '#' }}" class="text-xs text-zinc-400 hover:text-white transition-colors truncate w-32 hidden md:block">{{ $track->album->title ?? '-' }}</a>
                <span class="text-xs text-zinc-500 font-medium w-16 text-right tabular-nums">{{ $track->duration_formatted }}</span>
            </div>
            @endforeach
        </div>
    </section>
    @endif
</div>
</x-layout>
