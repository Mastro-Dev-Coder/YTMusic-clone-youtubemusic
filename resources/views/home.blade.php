<x-layout title="Home - {{ config('app.name') }}">
    @php
        $heroTracks = $topTracks->take(5);
        $heroTrack = $heroTracks->first();
        $heroCover = $heroTrack ? $heroTrack->cover ?? ($heroTrack->album?->cover ?? null) : null;
        $heroArtist = $heroTrack?->artist;
    @endphp

    @auth
        <div class="p-6 min-h-screen text-white overflow-y-auto relative pb-28">

            {{-- Hero Banner Professionale --}}
            <section class="hero-carousel-wrapper relative h-96 mb-8">

                {{-- Contenitore del carosello (SENZA overflow-hidden per permettere all'avatar di uscire) --}}
                <div class="relative h-full rounded-2xl shadow-2xl overflow-hidden" id="hero-carousel-wrapper">

                    <div class="hero-carousel-track flex h-full transition-transform duration-700 ease-in-out"
                        id="hero-track">
                        @foreach ($heroTracks as $i => $slide)
                            @php
                                $slideCover = $slide->cover ?? ($slide->album?->cover ?? null);
                                $slideArtist = $slide->artist;
                                $slideBg = $slideCover
                                    ? (str_starts_with($slideCover, 'http')
                                        ? $slideCover
                                        : asset('storage/' . $slideCover))
                                    : null;
                            @endphp

                            <div class="hero-slide w-full h-full flex-shrink-0 relative overflow-hidden">

                                {{-- BLOCCO SFONDO (Con overflow-hidden per mantenere i bordi arrotondati e le immagini compatte) --}}
                                <div class="absolute inset-0 overflow-hidden rounded-2xl">
                                    @if ($slideBg)
                                        <div class="absolute inset-0 bg-cover bg-center"
                                            style="background-image: url('{{ $slideBg }}');">
                                        </div>
                                    @else
                                        <div
                                            class="absolute inset-0 bg-gradient-to-br from-zinc-800 via-zinc-700 to-zinc-900">
                                        </div>
                                    @endif

                                    {{-- Gradienti standard --}}
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-[#121212] via-[#121212]/60 to-transparent">
                                    </div>
                                    <div class="absolute inset-0 bg-gradient-to-r from-black/40 to-transparent"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Nav arrows top-left --}}
                    <div class="absolute top-6 left-6 z-40 flex items-center gap-2">
                        <button id="hero-prev"
                            class="w-10 h-10 rounded-full bg-black/40 backdrop-blur-md hover:bg-black/60 flex items-center justify-center transition-all text-white border border-white/10">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 18l-6-6 6-6" />
                            </svg>
                        </button>
                        <button id="hero-next"
                            class="w-10 h-10 rounded-full bg-black/40 backdrop-blur-md hover:bg-black/60 flex items-center justify-center transition-all text-white border border-white/10">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 6l6 6-6 6" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="absolute top-0 left-0 right-0 h-full">
                    <div class="absolute bottom-0 left-0 right-0 p-6 pb-4 z-[999]">
                        <div class="flex items-end justify-between">

                            {{-- Nome dell'Artista --}}
                            <div class="relative pb-1">
                                <h1 class="text-4xl md:text-5xl font-bold text-white drop-shadow-lg tracking-tight">
                                    {{ $slideArtist?->name ?? 'Music' }}
                                </h1>

                                {{-- AVATAR DELL'ARTISTA (Posizionato assoluto rispetto al nome, esce sotto) --}}
                                <div class="absolute left-full top-[calc(50%+6px)] -translate-y-1/2 ml-4 z-[999] -mb-[70px] pointer-events-none">
                                    @if ($slideArtist && ($slideArtist->image ?? null))
                                        @php $ai = $slideArtist->image; @endphp
                                        
                                        <div class="w-[126px] h-[120px] flex items-center justify-center bg-zinc-950 pointer-events-auto"
                                             style="clip-path: path('M 63,2 C 88,2 113,14 121,40 C 128,62 128,86 117,105 C 108,118 85,120 63,120 C 41,120 18,118 9,105 C -2,86 -2,62 5,40 C 13,14 38,2 63,2 Z');">
                                            
                                            {{-- Cerchio perfetto dell'artista incassato con bordo nero --}}
                                            <div class="w-[98px] h-[98px] rounded-full overflow-hidden border-[4px] border-[#121212] shadow-lg">
                                                <img src="{{ str_starts_with($ai, 'http') ? $ai : asset('storage/' . $ai) }}"
                                                    class="w-full h-full object-cover">
                                            </div>
                                        </div>
                                    @else
                                        <div class="w-[120px] h-[120px] rounded-full bg-[#121212] flex items-center justify-center shadow-2xl border-[4px] border-[#121212] pointer-events-auto">
                                            <div class="w-[98px] h-[98px] rounded-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-2xl font-bold text-white shadow-lg border-[1px] border-[#2b2b2b]">
                                                {{ $slideArtist ? substr($slideArtist->name, 0, 1) : '?' }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="flex items-center gap-3 pb-1 relative z-10">
                                @php
                                    $td = json_encode(
                                        [
                                            'id' => $slide->id,
                                            'title' => $slide->title,
                                            'artist' => $slide->artist->name,
                                            'cover' => $slide->cover ?? ($slide->album?->cover ?? null),
                                            'file_path' => $slide->file_path,
                                            'duration' => $slide->duration,
                                            'duration_formatted' => $slide->duration_formatted,
                                            'is_explicit' => $slide->is_explicit,
                                        ],
                                        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP,
                                    );
                                @endphp
                                <button data-track='{{ $td }}' onclick="queueTrackFromCard(this)"
                                    class="flex items-center gap-2 bg-white hover:bg-zinc-200 text-black text-sm font-medium px-5 py-2 rounded-full transition-all active:scale-95 shadow-lg">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                        <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="1.5"></circle>
                                        <path
                                            d="M13.8876 9.9348C14.9625 10.8117 15.5 11.2501 15.5 12C15.5 12.7499 14.9625 13.1883 13.8876 14.0652C13.5909 14.3073 13.2966 14.5352 13.0261 14.7251C12.7888 14.8917 12.5201 15.064 12.2419 15.2332C11.1695 15.8853 10.6333 16.2114 10.1524 15.8504C9.6715 15.4894 9.62779 14.7336 9.54038 13.2222C9.51566 12.7947 9.5 12.3757 9.5 12C9.5 11.6243 9.51566 11.2053 9.54038 10.7778C9.62779 9.26636 9.6715 8.51061 10.1524 8.1496C10.6333 7.78859 11.1695 8.11466 12.2419 8.76679C12.5201 8.93597 12.7888 9.10831 13.0261 9.27492C13.2966 9.46483 13.5909 9.69274 13.8876 9.9348Z"
                                            stroke="currentColor" stroke-width="1.5"></path>
                                    </svg>
                                    {{ __('Play') }}
                                </button>
                                <button
                                    class="flex items-center gap-2 bg-white hover:bg-zinc-200 text-black text-sm font-medium px-5 py-2 rounded-full transition-all active:scale-95 shadow-lg">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                        <path opacity="0.5"
                                            d="M19.1414 5.00003C20.9097 6.80378 22 9.27458 22 12C22 14.7578 20.8836 17.2549 19.0782 19.064M5 19.1415C3.14864 17.3265 2 14.7974 2 12C2 9.235 3.12222 6.73208 4.93603 4.92188"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path opacity="0.5"
                                            d="M16.2849 8.04397C17.3458 9.05877 18 10.4488 18 11.9822C18 13.5338 17.3302 14.9386 16.2469 15.9564M7.8 16C6.68918 14.9789 6 13.556 6 11.9822C6 10.4266 6.67333 9.01843 7.76162 8"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path
                                            d="M13.6563 10.4511C14.5521 11.1088 15 11.4376 15 12C15 12.5624 14.5521 12.8912 13.6563 13.5489C13.4091 13.7304 13.1638 13.9014 12.9384 14.0438C12.7407 14.1688 12.5168 14.298 12.2849 14.4249C11.3913 14.914 10.9444 15.1586 10.5437 14.8878C10.1429 14.617 10.1065 14.0502 10.0337 12.9166C10.0131 12.596 10 12.2817 10 12C10 11.7183 10.0131 11.404 10.0337 11.0834C10.1065 9.94977 10.1429 9.38296 10.5437 9.1122C10.9444 8.84144 11.3913 9.08599 12.2849 9.57509C12.5168 9.70198 12.7407 9.83123 12.9384 9.95619C13.1638 10.0986 13.4091 10.2696 13.6563 10.4511Z"
                                            stroke="currentColor" stroke-width="1.5"></path>
                                    </svg>
                                    {{ __('Radio') }}
                                </button>
                                <a href="/radio"
                                    class="flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white text-sm font-medium px-5 py-2 rounded-full border border-white/10 transition-all active:scale-95 shadow-lg">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                        <path opacity="0.5" d="M19.1414 5.00003C20.9097 6.80378 22 9.27458 22 12C22 14.7578 20.8836 17.2549 19.0782 19.064M5 19.1415C3.14864 17.3265 2 14.7974 2 12C2 9.235 3.12222 6.73208 4.93603 4.92188" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M13.6563 10.4511C14.5521 11.1088 15 11.4376 15 12C15 12.5624 14.5521 12.8912 13.6563 13.5489C13.4091 13.7304 13.1638 13.9014 12.9384 14.0438C12.7407 14.1688 12.5168 14.298 12.2849 14.4249C11.3913 14.914 10.9444 15.1586 10.5437 14.8878C10.1429 14.617 10.1065 14.0502 10.0337 12.9166C10.0131 12.596 10 12.2817 10 12C10 11.7183 10.0131 11.404 10.0337 11.0834C10.1065 9.94977 10.1429 9.38296 10.5437 9.1122C10.9444 8.84144 11.3913 9.08599 12.2849 9.57509C12.5168 9.70198 12.7407 9.83123 12.9384 9.95619C13.1638 10.0986 13.4091 10.2696 13.6563 10.4511Z" stroke="currentColor" stroke-width="1.5"/>
                                    </svg>
                                    {{ __('Radio') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Main Content: Two-column --}}
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_340px] gap-8 mt-12">
                {{-- Left: Musics List --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Musics') }}</h2>
                        <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
                    </div>
                    <div class="space-y-1">
                        @foreach ($topTracks->take(5) as $i => $track)
                            @php
                                $td = json_encode(
                                    [
                                        'id' => $track->id,
                                        'title' => $track->title,
                                        'artist' => $track->artist->name,
                                        'cover' => $track->cover ?? ($track->album?->cover ?? null),
                                        'file_path' => $track->file_path,
                                        'duration' => $track->duration,
                                        'duration_formatted' => $track->duration_formatted,
                                        'is_explicit' => $track->is_explicit,
                                    ],
                                    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP,
                                );
                                $tc = $track->cover ?? ($track->album?->cover ?? null);
                            @endphp
                            <div data-track='{{ $td }}' onclick="queueTrackFromCard(this)"
                                class="group flex items-center gap-4 px-3 py-3 hover:bg-white/[5%] cursor-pointer transition-all rounded-lg">
                                {{-- Cover --}}
                                <div class="w-12 h-12 rounded-md overflow-hidden bg-zinc-800/60 flex-shrink-0 shadow-md">
                                    @if ($tc)
                                        <img src="{{ str_starts_with($tc, 'http') ? $tc : asset('storage/' . $tc) }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                class="text-zinc-600">
                                                <circle cx="11" cy="15" r="3.5" stroke="currentColor"
                                                    stroke-width="1.5" />
                                                <path d="M14.5 5.5l-6 1v8" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" />
                                                <path d="M8.5 14.5V4l11-1.5v10" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" />
                                                <circle cx="19" cy="12.5" r="3.5" stroke="currentColor"
                                                    stroke-width="1.5" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                {{-- Title --}}
                                <div class="flex-1 min-w-0">
                                    <p class="text-[15px] font-medium text-white truncate tracking-wide">
                                        {{ $track->title }}</p>
                                </div>
                                {{-- Artist --}}
                                <div class="hidden sm:block w-[140px] min-w-0">
                                    <p class="text-[14px] text-zinc-400 truncate">{{ $track->artist->name }}</p>
                                </div>
                                {{-- Duration --}}
                                <div class="hidden sm:block w-[50px] text-right">
                                    <span
                                        class="text-[14px] text-zinc-500 tabular-nums font-light">{{ $track->duration_formatted }}</span>
                                </div>
                                {{-- Like --}}
                                <button onclick="event.stopPropagation(); App.likeTrack({{ $track->id }})"
                                    class="text-zinc-500 hover:text-red-400 transition-colors p-1.5 rounded-lg"
                                    title="Like">
                                    <svg id="like-outline-{{ $track->id }}" width="18" height="18" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 5.5C7.5.826 2 4.275 2 9.138s4.02 7.454 6.962 9.774C10 19.729 11 20.5 12 20.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                        <path opacity=".5" d="M12 5.5C16.5.826 22 4.275 22 9.138s-4.02 7.454-6.962 9.774C14 19.729 13 20.5 12 20.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                    <svg id="like-filled-{{ $track->id }}" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"
                                        class="hidden text-red-500">
                                        <path d="M12 5.5C7.5.826 2 4.275 2 9.138s4.02 7.454 6.962 9.774C10 19.729 11 20.5 12 20.5" fill="currentColor"/>
                                        <path opacity=".5" d="M12 5.5C16.5.826 22 4.275 22 9.138s-4.02 7.454-6.962 9.774C14 19.729 13 20.5 12 20.5" fill="currentColor"/>
                                    </svg>
                                </button>
                                {{-- Solar Dots Icon --}}
                                <button onclick="event.stopPropagation();"
                                    class="text-zinc-500 hover:text-zinc-300 transition-colors p-1.5 rounded-lg"
                                    title="More">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <circle cx="12" cy="5.5" r="1.5" />
                                        <circle cx="12" cy="12" r="1.5" />
                                        <circle cx="12" cy="18.5" r="1.5" />
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Right: Videos Panel --}}
                <div class="w-full flex-shrink-0">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Videos') }}</h2>
                        <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
                    </div>
                    <div class="space-y-4">
                        @foreach ($trendingTracks->take(4) as $track)
                            @php
                                $td = json_encode(
                                    [
                                        'id' => $track->id,
                                        'title' => $track->title,
                                        'artist' => $track->artist->name,
                                        'cover' => $track->cover ?? ($track->album?->cover ?? null),
                                        'file_path' => $track->file_path,
                                        'duration' => $track->duration,
                                        'duration_formatted' => $track->duration_formatted,
                                        'is_explicit' => $track->is_explicit,
                                    ],
                                    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP,
                                );
                                $tc = $track->cover ?? ($track->album?->cover ?? null);
                            @endphp
                            <div data-track='{{ $td }}' onclick="queueTrackFromCard(this)"
                                class="group flex items-center gap-3 p-3 rounded-xl bg-[#1a1a1f] hover:bg-[#252528] cursor-pointer transition-all">
                                {{-- Thumbnail --}}
                                <div
                                    class="w-[130px] h-[74px] rounded-lg overflow-hidden bg-zinc-800/60 flex-shrink-0 relative shadow-lg">
                                    @if ($tc)
                                        <img src="{{ str_starts_with($tc, 'http') ? $tc : asset('storage/' . $tc) }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                class="text-zinc-600">
                                                <circle cx="11" cy="15" r="3.5" stroke="currentColor"
                                                    stroke-width="1.5" />
                                                <path d="M14.5 5.5l-6 1v8" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" />
                                                <path d="M8.5 14.5V4l11-1.5v10" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" />
                                                <circle cx="19" cy="12.5" r="3.5" stroke="currentColor"
                                                    stroke-width="1.5" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div
                                        class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 bg-black/60 transition-opacity rounded-lg">
                                        <div
                                            class="w-10 h-10 bg-white/90 rounded-full flex items-center justify-center shadow-lg">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="black"
                                                class="ml-0.5">
                                                <path
                                                    d="M8.932 5.342A.75.75 0 007.75 5.96v12.08a.75.75 0 001.182.618l9.545-6.04a.75.75 0 000-1.236l-9.545-6.04z" />
                                            </svg>
                                        </div>
                                    </div>

                                </div>
                                {{-- Info --}}
                                <div class="min-w-0 flex-1 pr-2">
                                    <p class="text-[14px] font-semibold text-white truncate leading-tight tracking-wide">
                                        {{ $track->title }}
                                    </p>
                                    <p class="text-[12px] text-zinc-400 truncate mt-1 font-light">
                                        {{ $track->artist->name }}</p>
                                </div>
                                <button onclick="event.stopPropagation();"
                                    class="text-zinc-500 hover:text-zinc-300 transition-colors p-1 rounded-lg flex-shrink-0"
                                    title="More">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <circle cx="12" cy="5.5" r="1.5" />
                                        <circle cx="12" cy="12" r="1.5" />
                                        <circle cx="12" cy="18.5" r="1.5" />
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Albums Carousel --}}
            <div class="mt-10">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight">{{ __('New Albums') }}</h2>
                    <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
                </div>
                <div class="w-full overflow-hidden relative">
                    <x-carousel>
                        @foreach ($newAlbums as $album)
                            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                                <x-album-card :album="$album" />
                            </div>
                        @endforeach
                    </x-carousel>
                </div>
            </div>

            {{-- Suggested for You --}}
            @if ($suggestedAlbums->count())
            <div class="mt-10">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Suggested for You') }}</h2>
                    <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
                </div>
                <div class="w-full overflow-hidden relative">
                    <x-carousel>
                        @foreach ($suggestedAlbums as $album)
                            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                                <x-album-card :album="$album" />
                            </div>
                        @endforeach
                    </x-carousel>
                </div>
            </div>
            @endif

            {{-- New Singles --}}
            @if ($newSingles->count())
            <div class="mt-10">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight">{{ __('New Singles') }}</h2>
                    <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
                </div>
                <div class="w-full overflow-hidden relative">
                    <x-carousel>
                        @foreach ($newSingles as $album)
                            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                                <x-album-card :album="$album" />
                            </div>
                        @endforeach
                    </x-carousel>
                </div>
            </div>
            @endif

            {{-- New EPs --}}
            @if ($newEps->count())
            <div class="mt-10">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight">{{ __('New EPs') }}</h2>
                    <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
                </div>
                <div class="w-full overflow-hidden relative">
                    <x-carousel>
                        @foreach ($newEps as $album)
                            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                                <x-album-card :album="$album" />
                            </div>
                        @endforeach
                    </x-carousel>
                </div>
            </div>
            @endif

            {{-- Featured Artists --}}
            @if ($featuredArtists->count())
            <div class="mt-10">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Featured Artists') }}</h2>
                    <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
                </div>
                <div class="w-full overflow-hidden relative">
                    <x-carousel>
                        @foreach ($featuredArtists as $artist)
                            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                                <x-artist-card :artist="$artist" />
                            </div>
                        @endforeach
                    </x-carousel>
                </div>
            </div>
            @endif

            {{-- Trending Tracks --}}
            @if ($trendingTracks->count())
            <div class="mt-10">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Trending Now') }}</h2>
                    <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
                </div>
                <div class="w-full overflow-hidden relative">
                    <x-carousel>
                        @foreach ($trendingTracks as $track)
                            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                                <x-track-card :track="$track" />
                            </div>
                        @endforeach
                    </x-carousel>
                </div>
            </div>
            @endif

            {{-- Genre Mixes --}}
            @foreach ($topGenres as $topGenre)
                @php $gTracks = $genreTracks->get($topGenre->id); @endphp
                @if ($gTracks && $gTracks->count())
                <div class="mt-10">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-xl font-bold text-white tracking-tight">{{ $topGenre->name }}</h2>
                        <a href="/genre/{{ $topGenre->slug }}" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('View all') }}</a>
                    </div>
                    <div class="w-full overflow-hidden relative">
                        <x-carousel>
                            @foreach ($gTracks as $gt)
                                <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                                    <x-track-card :track="$gt" />
                                </div>
                            @endforeach
                        </x-carousel>
                    </div>
                </div>
                @endif
            @endforeach

            {{-- Public Playlists --}}
            @if ($publicPlaylists->count())
            <div class="mt-10">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Playlists') }}</h2>
                    <a href="/library" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('View all') }}</a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    @foreach ($publicPlaylists as $playlist)
                        <a href="/library/playlist/{{ $playlist->slug }}" class="group">
                            <div class="aspect-square rounded-xl overflow-hidden bg-zinc-800/60 mb-2 shadow-md relative">
                                @if ($playlist->cover)
                                    <img src="{{ str_starts_with($playlist->cover, 'http') ? $playlist->cover : asset('storage/' . $playlist->cover) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-zinc-700 to-zinc-900">
                                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" class="text-zinc-500"><path d="M8.51 2h6.98c.232 0 .41 0 .566.015c1.108.109 2.015.775 2.4 1.672H5.544c.385-.897 1.292-1.563 2.4-1.672C8.098 2 8.276 2 8.51 2" fill="currentColor"/><path fill-rule="evenodd" d="M8.672 7.542h6.656c3.374 0 5.062 0 6.01.987s.724 2.511.278 5.56l-.422 2.892c-.35 2.391-.525 3.587-1.422 4.303s-2.22.716-4.867.716h-5.81c-2.646 0-3.97 0-4.867-.716s-1.072-1.912-1.422-4.303l-.422-2.891c-.447-3.05-.67-4.574.278-5.561s2.636-.987 6.01-.987M12.75 10.5a.75.75 0 0 0-1.5 0v4.378A2.25 2.25 0 1 0 12.75 17v-3.68c.67.543 1.512.93 2.25.93a.75.75 0 0 0 0-1.5c-.305 0-.886-.219-1.416-.69c-.519-.46-.834-1.021-.834-1.56" clip-rule="evenodd" fill="currentColor"/></svg>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity rounded-xl">
                                    <div class="w-12 h-12 rounded-full bg-white/90 flex items-center justify-center shadow-lg">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="black" class="ml-1"><path d="M8 5v14l11-7z"/></svg>
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm font-medium text-white truncate group-hover:text-red-400 transition-colors">{{ $playlist->title }}</p>
                            <p class="text-xs text-zinc-500 truncate">{{ $playlist->tracks_count }} {{ __('tracks') }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Script Professionale per Hero Carousel (Scorrimento) --}}
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const track = document.getElementById('hero-track');
                    const slides = track.querySelectorAll('.hero-slide');
                    const prevBtn = document.getElementById('hero-prev');
                    const nextBtn = document.getElementById('hero-next');
                    const wrapper = document.getElementById('hero-carousel-wrapper');

                    let currentIndex = 0;
                    const totalSlides = slides.length;
                    let autoplayTimer;

                    // Funzione per muovere il carosello
                    function goToSlide(index) {
                        if (index < 0) index = totalSlides - 1;
                        if (index >= totalSlides) index = 0;
                        currentIndex = index;
                        // Calcola lo scostamento in percentuale
                        track.style.transform = `translateX(-${currentIndex * 100}%)`;
                    }

                    function nextSlide() {
                        goToSlide(currentIndex + 1);
                    }

                    function prevSlide() {
                        goToSlide(currentIndex - 1);
                    }

                    // Autoplay
                    function startAutoplay() {
                        stopAutoplay();
                        autoplayTimer = setInterval(nextSlide, 5000);
                    }

                    function stopAutoplay() {
                        if (autoplayTimer) clearInterval(autoplayTimer);
                    }

                    // Eventi sui pulsanti (ferma e riavvia autoplay)
                    prevBtn.addEventListener('click', function() {
                        prevSlide();
                        startAutoplay();
                    });
                    nextBtn.addEventListener('click', function() {
                        nextSlide();
                        startAutoplay();
                    });

                    // Pausa su hover e riparti al mouseout
                    wrapper.addEventListener('mouseenter', stopAutoplay);
                    wrapper.addEventListener('mouseleave', startAutoplay);

                    // Avvia il carosello
                    startAutoplay();
                });
            </script>
        </div>
    @else
        {{-- Guest Hero --}}
        <section class="relative mb-6 mx-5 md:mx-8 rounded-2xl overflow-hidden" style="height: 280px;">
            <div class="absolute inset-0 bg-gradient-to-br from-red-900/40 via-zinc-800 to-zinc-900"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
            <div class="relative z-10 h-full flex flex-col justify-end p-6 md:p-8">
                <h1 class="text-3xl md:text-4xl font-bold text-white drop-shadow-lg">{{ __('Discover Your Sound') }}</h1>
                <p class="text-sm text-zinc-300 mt-2 max-w-md">{{ __('Sign in to listen to music, create playlists, and discover new artists.') }}</p>
                <div class="flex items-center gap-3 mt-5">
                    <a href="/login"
                        class="bg-white text-black text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-zinc-200 transition-all">{{ __('Sign In') }}</a>
                    <a href="/register"
                        class="text-sm font-medium text-zinc-400 hover:text-white transition-colors px-4 py-2.5">{{ __('Register') }}</a>
                </div>
            </div>
        </section>
    @endauth

</x-layout>
