<x-layout :title="$artist->name . ' - ' . config('app.name')">
<div class="p-4 md:p-6 lg:p-8 space-y-6 animate-fade-in">
    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-3xl p-6 md:p-8 lg:p-10 bg-gradient-to-br from-purple-900/25 via-zinc-900 to-red-900/15 border border-white/5">
        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
        <div class="relative flex items-end gap-6">
            <div class="relative">
                @php $aiUrl = $artist->image ? (str_starts_with($artist->image, 'http') ? $artist->image : asset('storage/' . $artist->image)) : null; @endphp
                @if($aiUrl)
                <img src="{{ $aiUrl }}" alt="{{ $artist->name }}" class="w-32 h-32 md:w-48 md:h-48 rounded-full object-cover shadow-2xl ring-2 ring-white/10">
                @else
                <div class="w-32 h-32 md:w-48 md:h-48 rounded-full bg-zinc-800/60 flex items-center justify-center shadow-2xl ring-2 ring-white/10"><x-icon name="user" size="64" class="text-zinc-600" /></div>
                @endif
                @if($artist->verified)
                <div class="absolute -bottom-1 -right-1 w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center shadow-xl border-3 border-zinc-900">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                </div>
                @endif
            </div>
            <div>
                @if($artist->verified)
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-400 mb-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                    {{ __('Verified Artist') }}
                </span>
                @endif
                <h1 class="text-3xl md:text-5xl lg:text-7xl font-bold text-white">{{ $artist->name }}</h1>
                <p class="mt-2 text-zinc-400 text-sm flex items-center gap-1.5">
                    <x-icon name="users-group" size="14" class="text-zinc-500" />
                    {{ number_format($artist->followers_count / 1000000, 1) }}M {{ __('followers') }}
                </p>
            </div>
        </div>
    </section>

    {{-- Play/Follow Buttons --}}
    <div class="flex items-center gap-4">
        <button data-tracks='{{ json_encode($topTracks->map(fn($t) => [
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
        <button id="follow-artist-btn"
            onclick="window.App.followArtist({{ $artist->id }})"
            class="flex items-center gap-2 border border-zinc-700/50 hover:border-zinc-500 text-zinc-300 hover:text-white px-6 py-2.5 rounded-full font-medium transition-all duration-200 hover:bg-zinc-800/40">
            <x-icon name="heart" size="18" class="follow-icon" />
            <span class="follow-text">{{ __('Follow') }}</span>
        </button>
        @endauth
    </div>

    {{-- Bio --}}
    @if($artist->bio)
    <section class="max-w-2xl">
        <p class="text-zinc-400 text-sm leading-relaxed">{{ $artist->bio }}</p>
    </section>
    @endif

    {{-- Top Tracks --}}
    @if($topTracks->count())
    <section>
        <h2 class="text-lg font-bold mb-4 text-white">{{ __('Popular') }}</h2>
        <div class="space-y-0.5">
            @foreach($topTracks as $track)
            @php
            $ad = json_encode([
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
                 data-track='{{ $ad }}' onclick="queueTrackFromCard(this)">
                <span class="text-sm text-zinc-600 w-8 text-center font-medium">{{ $loop->iteration }}</span>
                @php $tc = $track->cover ?? ($track->album?->cover ?? null); @endphp
                @if($tc)
                <img src="{{ str_starts_with($tc, 'http') ? $tc : asset('storage/'.$tc) }}" alt="" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                @else
                <div class="w-10 h-10 rounded-lg bg-zinc-800/60 flex items-center justify-center flex-shrink-0"><x-icon name="music-note" size="18" class="text-zinc-600" /></div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ $track->title }}</p>
                    @if($track->album)
                    <p class="text-xs text-zinc-400 truncate">{{ $track->album->title }}</p>
                    @endif
                </div>
                @if($track->is_explicit)
                <span class="bg-zinc-800/60 text-zinc-400 text-[10px] font-bold px-1.5 py-0.5 rounded">E</span>
                @endif
                <span class="text-xs text-zinc-500 font-medium">{{ number_format($track->plays_count / 1000000, 1) }}M</span>
                <span class="text-xs text-zinc-500 font-medium">{{ $track->duration_formatted }}</span>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Discography --}}
    @if($albums->count())
    <section>
        <h2 class="text-lg font-bold mb-4 text-white">{{ __('Discography') }}</h2>
        <x-carousel>
            @foreach($albums as $album)
            <div class="w-[160px] sm:w-[180px]">
                <x-album-card :album="$album" />
            </div>
            @endforeach
        </x-carousel>
    </section>
    @endif
</div>

@auth
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.App && {{ $artist->id }}) {
        window.App.checkFollowedArtist({{ $artist->id }});
    }
});
</script>
@endauth
</x-layout>
