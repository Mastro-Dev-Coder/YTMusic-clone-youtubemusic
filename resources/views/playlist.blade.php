<x-layout :title="$playlist->name . ' - ' . config('app.name')">
<div class="p-4 md:p-6 lg:p-8 space-y-6 animate-fade-in">
    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-red-900/15 via-zinc-900 to-purple-900/15 p-6 md:p-8 lg:p-10 border border-white/5">
        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
        <div class="relative flex items-end gap-6">
            <div class="w-32 h-32 md:w-48 md:h-48 rounded-2xl bg-zinc-800/50 flex items-center justify-center shadow-2xl ring-2 ring-white/10">
                <x-icon name="music-note" size="48" class="text-zinc-600" />
            </div>
            <div>
                <span class="text-xs font-semibold text-zinc-400 uppercase tracking-widest">{{ __('Playlist') }}</span>
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold mt-1 text-white">{{ $playlist->name }}</h1>
                <p class="mt-2 text-sm text-zinc-400">{{ $playlist->tracks_count }} {{ __('tracks · Created by') }} {{ $playlist->user->name }}</p>
            </div>
        </div>
    </section>

    {{-- Play/Save Buttons --}}
    <div class="flex items-center gap-4">
        <button data-tracks='{{ json_encode($playlist->tracks->map(fn($t) => [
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
    @if($playlist->tracks->count())
    <section>
        <div class="space-y-0.5">
            <div class="flex items-center gap-4 px-4 py-2 text-[11px] text-zinc-500 font-semibold uppercase tracking-wider">
                <span class="w-8 text-center">{{ __('#') }}</span>
                <span class="flex-1">{{ __('Title') }}</span>
                <span class="w-32 hidden md:block">{{ __('Album') }}</span>
                <span class="w-16 text-right flex items-center justify-end gap-1"><x-icon name="clock" size="12" /></span>
            </div>
            @foreach($playlist->tracks as $track)
            @php
            $ptd = json_encode([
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
                 data-track='{{ $ptd }}' onclick="queueTrackFromCard(this)">
                <span class="text-sm text-zinc-600 w-8 text-center font-medium group-hover:hidden">{{ $loop->iteration }}</span>
                <div class="hidden group-hover:flex w-8 justify-center"><x-icon name="play" size="14" class="text-white" /></div>
                @php $pc = $track->cover ?? ($track->album?->cover ?? null); @endphp
                @if($pc)
                <img src="{{ $pc }}" alt="" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                @else
                <div class="w-10 h-10 rounded-lg bg-zinc-800/60 flex items-center justify-center flex-shrink-0"><x-icon name="music-note" size="18" class="text-zinc-600" /></div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ $track->title }}</p>
                    <p class="text-xs text-zinc-400 truncate">{{ $track->artist->name }}</p>
                </div>
                <p class="text-xs text-zinc-400 truncate w-32 hidden md:block">{{ $track->album->title ?? '-' }}</p>
                <span class="text-xs text-zinc-500 font-medium w-16 text-right tabular-nums">{{ $track->duration_formatted }}</span>
            </div>
            @endforeach
        </div>
    </section>
    @else
    <div class="flex flex-col items-center justify-center py-20 text-center">
        <div class="w-14 h-14 bg-zinc-800/40 rounded-xl flex items-center justify-center mb-3">
            <x-icon name="music-note" size="28" class="text-zinc-600" />
        </div>
        <h3 class="text-lg font-bold text-zinc-300 mb-2">{{ __('This playlist is empty') }}</h3>
        <p class="text-zinc-500 text-sm">{{ __('Add some tracks to get started.') }}</p>
    </div>
    @endif
</div>
</x-layout>