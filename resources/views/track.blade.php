<x-layout :title="$track->title . ' - ' . config('app.name')" body-attr="data-track-page">
<div class="p-4 md:p-6 lg:p-8 space-y-6 animate-fade-in max-w-4xl">
    {{-- Track Hero --}}
    <section class="flex flex-col md:flex-row items-start gap-6 md:gap-10">
        {{-- Cover --}}
        <div class="w-full md:w-72 flex-shrink-0">
            @php $tc = $track->cover ?? ($track->album?->cover ?? null); @endphp
            @if($tc)
            <img src="{{ str_starts_with($tc, 'http') ? $tc : '/storage/' . $tc }}"
                 alt="{{ $track->title }}"
                 class="w-full aspect-square rounded-2xl object-cover shadow-2xl ring-2 ring-white/10 album-art">
            @else
            <div class="w-full aspect-square rounded-2xl bg-zinc-800/60 flex items-center justify-center shadow-2xl ring-2 ring-white/10">
                <x-icon name="music-note" :size="80" class="text-zinc-600" />
            </div>
            @endif
        </div>

        {{-- Info --}}
        <div class="flex-1 min-w-0 pt-2">
            @if($track->album && $track->album->type)
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-widest">{{ $track->album->type }}</span>
            @endif
            <h1 class="text-3xl md:text-5xl font-bold text-white mt-1 leading-tight">{{ $track->title }}</h1>

            <div class="flex items-center gap-2 mt-3 flex-wrap">
                <a href="/artist/{{ $track->artist->slug }}" class="text-lg font-medium text-zinc-300 hover:text-white transition-colors">{{ $track->artist->name }}</a>
                @if($track->album)
                <span class="text-zinc-600">·</span>
                <a href="/album/{{ $track->album->slug }}" class="text-lg text-zinc-400 hover:text-white transition-colors">{{ $track->album->title }}</a>
                @endif
                @if($track->is_explicit)
                <span class="bg-zinc-800 text-zinc-400 text-[10px] font-bold px-1.5 py-0.5 rounded ml-1">E</span>
                @endif
            </div>

            <div class="flex items-center gap-4 mt-4 text-sm text-zinc-500">
                <span>
                    <x-icon name="clock" :size="16" class="inline mr-1 -mt-0.5" />
                    {{ $track->duration_formatted }}
                </span>
                @if($track->plays_count)
                <span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="inline mr-1 -mt-0.5">
                        <path d="M22 12C22 12 18.3636 19 12 19C5.63636 19 2 12 2 12C2 12 5.63636 5 12 5C18.3636 5 22 12 22 12Z" stroke="currentColor" stroke-width="1.5" opacity="0.5"/>
                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                    {{ number_format($track->plays_count) }} {{ __('plays') }}
                </span>
                @endif
            </div>

            {{-- Action buttons --}}
            <div class="flex items-center gap-3 mt-6">
                <button onclick="window.App.playTrack({{ json_encode([
                    'id' => $track->id,
                    'title' => $track->title,
                    'artist' => $track->artist->name,
                    'cover' => $track->cover ?? ($track->album?->cover ?? null),
                    'file_path' => $track->file_path,
                    'duration' => $track->duration,
                    'duration_formatted' => $track->duration_formatted,
                    'is_explicit' => $track->is_explicit,
                    'slug' => $track->slug,
                ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) }}, [])"
                    class="flex items-center gap-2.5 bg-white text-black px-7 py-2.5 rounded-full font-semibold transition-all duration-200 hover:scale-[1.02] active:scale-[0.98] shadow-lg">
                    <x-icon name="play" :size="20" class="text-black ml-0.5" />
                    {{ __('Play') }}
                </button>
                <button onclick="window.App.likeTrack({{ $track->id }})"
                    class="flex items-center gap-2 border border-zinc-700/50 hover:border-zinc-500 text-zinc-300 hover:text-white px-6 py-2.5 rounded-full font-medium transition-all duration-200 hover:bg-zinc-800/40">
                    <svg id="like-outline-{{ $track->id }}" width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M12 5.5C7.5.826 2 4.275 2 9.138s4.02 7.454 6.962 9.774C10 19.729 11 20.5 12 20.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path opacity=".5" d="M12 5.5C16.5.826 22 4.275 22 9.138s-4.02 7.454-6.962 9.774C14 19.729 13 20.5 12 20.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <svg id="like-filled-{{ $track->id }}" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"
                        class="hidden text-red-500">
                        <path d="M12 5.5C7.5.826 2 4.275 2 9.138s4.02 7.454 6.962 9.774C10 19.729 11 20.5 12 20.5" fill="currentColor"/>
                        <path opacity=".5" d="M12 5.5C16.5.826 22 4.275 22 9.138s-4.02 7.454-6.962 9.774C14 19.729 13 20.5 12 20.5" fill="currentColor"/>
                    </svg>
                    <span>{{ __('Like') }}</span>
                </button>
            </div>
        </div>
    </section>

    {{-- From Same Album --}}
    @if($fromAlbum && $fromAlbum->count())
    <section>
        @if($track->album)
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-white">{{ __('From') }} <a href="/album/{{ $track->album->slug }}" class="hover:text-red-400 transition-colors">{{ $track->album->title }}</a></h2>
            <a href="/album/{{ $track->album->slug }}" class="text-xs text-zinc-400 hover:text-white transition-colors">{{ __('View album') }}</a>
        </div>
        @endif
        <div class="space-y-0.5">
            @foreach($fromAlbum as $albumTrack)
            @php
            $at = json_encode([
                'id' => $albumTrack->id,
                'title' => $albumTrack->title,
                'artist' => $albumTrack->artist->name,
                'cover' => $albumTrack->cover ?? ($albumTrack->album?->cover ?? null),
                'file_path' => $albumTrack->file_path,
                'duration' => $albumTrack->duration,
                'duration_formatted' => $albumTrack->duration_formatted,
                'is_explicit' => $albumTrack->is_explicit,
            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
            @endphp
            <div class="flex items-center gap-3 px-4 py-2.5 hover:bg-zinc-800/40 transition-all group cursor-pointer rounded-xl"
                 data-track='{{ $at }}' onclick="queueTrackFromCard(this)">
                <span class="text-sm text-zinc-600 w-6 text-center font-medium">{{ $loop->iteration }}</span>
                @php $atc = $albumTrack->cover ?? ($albumTrack->album?->cover ?? null); @endphp
                @if($atc)
                <img src="{{ str_starts_with($atc, 'http') ? $atc : '/storage/' . $atc }}" alt="" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                @else
                <div class="w-10 h-10 rounded-lg bg-zinc-800/60 flex items-center justify-center flex-shrink-0">
                    <x-icon name="music-note" :size="18" class="text-zinc-600" />
                </div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ $albumTrack->title }}</p>
                    <p class="text-xs text-zinc-400 truncate">{{ $albumTrack->artist->name }}</p>
                </div>
                @if($albumTrack->is_explicit)
                <span class="bg-zinc-800/60 text-zinc-400 text-[10px] font-bold px-1.5 py-0.5 rounded">E</span>
                @endif
                <span class="text-xs text-zinc-500 font-medium tabular-nums">{{ $albumTrack->duration_formatted }}</span>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Related Tracks --}}
    @if($related->count())
    <section>
        <h2 class="text-lg font-bold text-white mb-4">{{ __('You Might Also Like') }}</h2>
        <div class="space-y-0.5">
            @foreach($related as $relatedTrack)
            @php
            $rt = json_encode([
                'id' => $relatedTrack->id,
                'title' => $relatedTrack->title,
                'artist' => $relatedTrack->artist->name,
                'cover' => $relatedTrack->cover ?? ($relatedTrack->album?->cover ?? null),
                'file_path' => $relatedTrack->file_path,
                'duration' => $relatedTrack->duration,
                'duration_formatted' => $relatedTrack->duration_formatted,
                'is_explicit' => $relatedTrack->is_explicit,
            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
            @endphp
            <div class="flex items-center gap-3 px-4 py-2.5 hover:bg-zinc-800/40 transition-all group cursor-pointer rounded-xl"
                 data-track='{{ $rt }}' onclick="queueTrackFromCard(this)">
                @php $rtc = $relatedTrack->cover ?? ($relatedTrack->album?->cover ?? null); @endphp
                @if($rtc)
                <img src="{{ str_starts_with($rtc, 'http') ? $rtc : '/storage/' . $rtc }}" alt="" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                @else
                <div class="w-10 h-10 rounded-lg bg-zinc-800/60 flex items-center justify-center flex-shrink-0">
                    <x-icon name="music-note" :size="18" class="text-zinc-600" />
                </div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ $relatedTrack->title }}</p>
                    <p class="text-xs text-zinc-400 truncate">{{ $relatedTrack->artist->name }}</p>
                </div>
                <span class="text-xs text-zinc-500 font-medium tabular-nums">{{ $relatedTrack->duration_formatted }}</span>
                <button onclick="event.stopPropagation(); window.App.playTrack({{ json_encode([
                    'id' => $relatedTrack->id,
                    'title' => $relatedTrack->title,
                    'artist' => $relatedTrack->artist->name,
                    'cover' => $relatedTrack->cover ?? ($relatedTrack->album?->cover ?? null),
                    'file_path' => $relatedTrack->file_path,
                    'duration' => $relatedTrack->duration,
                    'duration_formatted' => $relatedTrack->duration_formatted,
                    'is_explicit' => $relatedTrack->is_explicit,
                ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) }}, [])"
                    class="text-zinc-500 hover:text-white p-2 rounded-xl hover:bg-zinc-700/50 transition-all">
                    <x-icon name="play" :size="18" />
                </button>
            </div>
            @endforeach
        </div>
    </section>
    @endif
</div>

@auth
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.App) {
        window.App.checkLikeStatus({{ $track->id }});
    }
});
</script>
@endauth
</x-layout>
