<x-layout :title="$album->title . ' - ' . config('app.name')">
<div class="p-4 md:p-6 lg:p-8 space-y-6 animate-fade-in">
    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-3xl p-6 md:p-8 lg:p-10 border border-white/5" style="background: linear-gradient(135deg, #1a1a2e20, #16213e15)">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        <div class="relative flex items-end gap-6">
            @php $acUrl = $album->cover ? (str_starts_with($album->cover, 'http') ? $album->cover : asset('storage/' . $album->cover)) : null; @endphp
            @if($acUrl)
            <img src="{{ $acUrl }}" alt="{{ $album->title }}" class="w-32 h-32 md:w-48 md:h-48 rounded-2xl object-cover shadow-2xl ring-2 ring-white/10">
            @else
            <div class="w-32 h-32 md:w-48 md:h-48 rounded-2xl bg-zinc-800/60 flex items-center justify-center shadow-2xl ring-2 ring-white/10"><x-icon name="disc" size="64" class="text-zinc-600" /></div>
            @endif
            <div>
                <span class="text-xs font-semibold text-zinc-400 uppercase tracking-widest">{{ $album->type }}</span>
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold mt-1 text-white">{{ $album->title }}</h1>
                <div class="flex items-center gap-2 mt-2 flex-wrap">
                    <a href="/artist/{{ $album->artist->slug }}" class="text-sm font-medium text-white hover:text-red-400 transition-colors flex items-center gap-1.5"><x-icon name="user-circle" size="14" class="text-zinc-500" /> {{ $album->artist->name }}</a>
                    <span class="text-zinc-600">·</span>
                    <span class="text-sm text-zinc-400 flex items-center gap-1.5"><x-icon name="calendar" size="14" class="text-zinc-500" /> {{ $album->year }}</span>
                    <span class="text-zinc-600">·</span>
                    <span class="text-sm text-zinc-400 flex items-center gap-1.5"><x-icon name="music-note" size="14" class="text-zinc-500" /> {{ $album->tracks->count() }} {{ __('songs') }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Play/Save Buttons --}}
    <div class="flex items-center gap-4">
        <button id="play-all-btn" data-tracks='{{ json_encode($album->tracks->map(fn($t) => [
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
        @auth
        <button id="save-album-btn"
            onclick="window.App.saveAlbum({{ $album->id }})"
            class="flex items-center gap-2 border border-zinc-700/50 hover:border-zinc-500 text-zinc-300 hover:text-white px-6 py-2.5 rounded-full font-medium transition-all duration-200 hover:bg-zinc-800/40">
            <x-icon name="heart" size="18" class="save-icon" />
            <span class="save-text">{{ __('Save') }}</span>
        </button>
        @endauth
    </div>

    {{-- Track List --}}
    <section>
        <div class="space-y-0.5">
            {{-- Header --}}
            <div class="flex items-center gap-4 px-4 py-2 text-[11px] text-zinc-500 font-semibold uppercase tracking-wider">
                <span class="w-8 text-center">{{ __('#') }}</span>
                <span class="flex-1">{{ __('Title') }}</span>
                <span class="w-20 text-right hidden sm:block">{{ __('Plays') }}</span>
                <span class="w-16 text-right flex items-center justify-end gap-1"><x-icon name="clock" size="12" /></span>
            </div>
            {{-- Tracks --}}
            @foreach($album->tracks as $track)
            @php
            $td = json_encode([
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
                 data-track='{{ $td }}' onclick="queueTrackFromCard(this)">
                <span class="text-sm text-zinc-600 w-8 text-center font-medium group-hover:hidden">{{ $track->track_number }}</span>
                <div class="hidden group-hover:flex w-8 justify-center"><x-icon name="play" size="14" class="text-white" /></div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ $track->title }}</p>
                    <p class="text-xs text-zinc-400 truncate">{{ $track->artist->name }}</p>
                </div>
                @if($track->is_explicit)
                <span class="bg-zinc-800/60 text-zinc-400 text-[10px] font-bold px-1.5 py-0.5 rounded">E</span>
                @endif
                <span class="text-xs text-zinc-500 font-medium w-20 text-right hidden sm:block">{{ number_format($track->plays_count / 1000000, 1) }}M</span>
                <span class="text-xs text-zinc-500 font-medium w-16 text-right tabular-nums">{{ $track->duration_formatted }}</span>
            </div>
            @endforeach
        </div>
    </section>
</div>

@auth
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.App && {{ $album->id }}) {
        window.App.checkSavedAlbum({{ $album->id }});
    }
});
</script>
@endauth
</x-layout>