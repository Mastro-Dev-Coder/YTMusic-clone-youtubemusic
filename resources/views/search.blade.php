<x-layout title="{{ $query ? $query . ' - ' . __('Search') . ' - ' . config('app.name') : __('Search') . ' - ' . config('app.name') }}">
<div class="p-4 md:p-6 lg:p-8 space-y-8 animate-fade-in pb-32">

    {{-- Search Bar --}}
    <div class="max-w-2xl">
        <form action="/search" method="GET" id="search-form" autocomplete="off">
            <div class="relative group">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500 group-focus-within:text-red-400 transition-colors pointer-events-none">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11.5" cy="11.5" r="9.5" opacity=".5"/><path d="M18.5 18.5L22 22" stroke-linecap="round"/></svg>
                </div>
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="{{ __('Search songs, artists, albums...') }}"
                    id="search-input"
                    class="w-full bg-white/[4%] border border-white/[8%] rounded-2xl py-4 pl-12 pr-14 text-base text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500/40 transition-all duration-200">
                @if($query)
                <button type="button" onclick="document.getElementById('search-input').value='';document.getElementById('search-form').submit()"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-white transition-colors p-1 rounded-full hover:bg-zinc-800/60">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M18 6L6 18"/><path d="M6 6l12 12"/></svg>
                </button>
                @endif
            </div>
        </form>
    </div>

    @if(empty($query))
        {{-- Empty State --}}
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <div class="w-20 h-20 bg-gradient-to-br from-red-500/10 to-purple-500/10 rounded-3xl flex items-center justify-center mb-6 border border-white/[4%]">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" class="text-zinc-500"><circle cx="11.5" cy="11.5" r="9.5" opacity=".5"/><path d="M18.5 18.5L22 22" stroke-linecap="round"/></svg>
            </div>
            <h2 class="text-2xl font-bold text-white mb-2 tracking-tight">{{ __('Search your music') }}</h2>
            <p class="text-zinc-500 text-sm max-w-md">{{ __('Find your favorite songs, artists, albums, and playlists.') }}</p>
            <div class="flex flex-wrap gap-2 mt-8 justify-center max-w-lg">
                @php $quickGenres = \App\Models\Genre::whereHas('tracks')->inRandomOrder()->take(6)->get(); @endphp
                @foreach($quickGenres as $qg)
                <a href="/genre/{{ $qg->slug }}"
                    class="text-xs px-4 py-2 rounded-full border border-white/[6%] text-zinc-400 hover:text-white hover:border-white/[15%] hover:bg-white/[3%] transition-all">
                    {{ $qg->name }}
                </a>
                @endforeach
            </div>
        </div>
    @else
        <div class="space-y-8">

            {{-- Results Header --}}
            <div class="flex items-center justify-between">
                <p class="text-sm text-zinc-500">
                    @if($totalResults > 0)
                        {{ $totalResults }} {{ __('results for') }} <span class="text-white font-medium">"{{ $query }}"</span>
                    @endif
                </p>
            </div>

            @if($totalResults === 0)
                {{-- No Results --}}
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-16 h-16 bg-zinc-800/30 rounded-2xl flex items-center justify-center mb-5 border border-white/[4%]">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" class="text-zinc-600"><circle cx="11.5" cy="11.5" r="9.5" opacity=".5"/><path d="M18.5 18.5L22 22" stroke-linecap="round"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-zinc-300 mb-2">{{ __('No results found') }}</h3>
                    <p class="text-zinc-500 text-sm max-w-sm">{{ __('Try searching for something else.') }}</p>
                    <div class="flex flex-wrap gap-2 mt-6 justify-center">
                        @php $fallbackGenres = \App\Models\Genre::whereHas('tracks')->inRandomOrder()->take(4)->get(); @endphp
                        @foreach($fallbackGenres as $fg)
                        <a href="/genre/{{ $fg->slug }}" class="text-xs px-4 py-2 rounded-full border border-white/[6%] text-zinc-400 hover:text-white transition-all">{{ $fg->name }}</a>
                        @endforeach
                    </div>
                </div>
            @else

                {{-- Top Result --}}
                @if($topResult)
                <section>
                    <h2 class="text-lg font-bold text-white mb-4 tracking-tight">{{ __('Top Result') }}</h2>
                    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-zinc-900/80 to-zinc-900/40 hover:from-zinc-800/80 hover:to-zinc-800/40 border border-white/[4%] hover:border-white/[8%] transition-all duration-300 group"
                         @if($topResult['type'] === 'artist') onclick="window.location='/artist/{{ $topResult['slug'] }}'" @elseif($topResult['type'] === 'album') onclick="window.location='/album/{{ $topResult['slug'] }}'" @endif>
                        <div class="absolute top-0 right-0 w-48 h-48 bg-gradient-to-bl from-red-500/5 to-transparent rounded-full -translate-y-1/2 translate-x-1/2"></div>
                        <div class="p-6 md:p-8 flex items-start gap-6 relative">
                            @if($topResult['image'])
                            <div class="w-28 h-28 md:w-32 md:h-32 rounded-2xl overflow-hidden shadow-2xl flex-shrink-0 ring-2 ring-white/[6%]">
                                <img src="{{ $topResult['image'] }}" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            @else
                            <div class="w-28 h-28 md:w-32 md:h-32 rounded-2xl bg-gradient-to-br from-zinc-700 to-zinc-900 flex items-center justify-center flex-shrink-0 shadow-2xl ring-2 ring-white/[6%]">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" class="text-zinc-500"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="1.2" opacity=".5"/><path d="M12 7v5l3 3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
                            </div>
                            @endif
                            <div class="flex-1 min-w-0 pt-2">
                                <h3 class="text-2xl md:text-3xl font-bold text-white truncate group-hover:text-red-400 transition-colors">{{ $topResult['name'] }}</h3>
                                <p class="text-sm text-zinc-400 mt-1.5 truncate">{{ $topResult['subtitle'] }}</p>
                                <div class="flex items-center gap-3 mt-4">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-400 bg-white/[4%] px-3 py-1.5 rounded-full uppercase tracking-wider border border-white/[4%]">
                                        @if($topResult['verified'])
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" class="text-blue-400"><path d="M10.081 3.386c.783-1.032 2.31-1.032 3.093 0l.578.762c.302.398.722.68 1.197.806l.952.254c1.174.313 1.607 1.68.768 2.588l-.57.618c-.298.323-.482.73-.526 1.164l-.07.98c-.086 1.211-1.036 2.126-2.265 2.126s-2.179-.915-2.265-2.126l-.07-.98a1.7 1.7 0 0 0-.526-1.164l-.57-.618c-.839-.909-.406-2.275.768-2.588l.952-.254a1.7 1.7 0 0 0 1.197-.806z"/><circle cx="12" cy="18" r="2" opacity=".5"/></svg>
                                        @endif
                                        {{ ucfirst($topResult['type']) }}
                                    </span>
                                    @if($topResult['type'] === 'track' && isset($topResult['track_data']))
                                    @php $ttd = json_encode($topResult['track_data'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); @endphp
                                    <button data-track='{{ $ttd }}' onclick="event.stopPropagation();queueTrackFromCard(this)"
                                        class="flex items-center gap-2 bg-red-500 hover:bg-red-400 text-white text-sm font-semibold px-5 py-2 rounded-full transition-all active:scale-95 shadow-lg shadow-red-500/20">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                        {{ __('Play') }}
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                @endif

                {{-- Songs --}}
                @if($tracks->count())
                <section>
                    <h2 class="text-lg font-bold text-white mb-4 tracking-tight">{{ __('Songs') }} <span class="text-sm font-normal text-zinc-500">({{ $tracks->count() }})</span></h2>
                    <div class="space-y-0.5">
                        @foreach($tracks as $track)
                        @php
                        $std = json_encode([
                            'id' => $track->id, 'title' => $track->title, 'artist' => $track->artist->name,
                            'cover' => $track->cover ?? ($track->album?->cover ?? null),
                            'file_path' => $track->file_path, 'duration' => $track->duration,
                            'duration_formatted' => $track->duration_formatted, 'is_explicit' => $track->is_explicit,
                        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                        $stc = $track->cover ?? ($track->album?->cover ?? null);
                        @endphp
                        <div data-track='{{ $std }}' onclick="queueTrackFromCard(this)"
                            class="group flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-white/[4%] cursor-pointer transition-all">
                            <div class="w-11 h-11 rounded-lg overflow-hidden bg-zinc-800/60 flex-shrink-0 shadow-md relative">
                                @if($stc)
                                <img src="{{ str_starts_with($stc, 'http') ? $stc : asset('storage/'.$stc) }}" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                <div class="w-full h-full flex items-center justify-center"><x-icon name="music-note" size="18" class="text-zinc-600" /></div>
                                @endif
                                <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity rounded-lg">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="white" class="ml-0.5"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0 grid grid-cols-1 md:grid-cols-3 gap-1 md:gap-4">
                                <p class="text-sm font-medium text-white truncate group-hover:text-red-400 transition-colors">{{ $track->title }}</p>
                                <p class="text-sm text-zinc-400 truncate hidden md:block">{{ $track->artist->name }}</p>
                                <p class="text-sm text-zinc-500 truncate hidden md:block">{{ $track->album?->title ?? '-' }}</p>
                            </div>
                            <div class="flex items-center gap-3 flex-shrink-0">
                                @if($track->is_explicit)
                                <span class="bg-zinc-700/60 text-zinc-400 text-[10px] font-bold px-1.5 py-0.5 rounded">E</span>
                                @endif
                                <span class="text-xs text-zinc-500 font-medium tabular-nums w-10 text-right">{{ $track->duration_formatted }}</span>
                                <button onclick="event.stopPropagation();App.likeTrack({{ $track->id }})"
                                    class="text-zinc-600 hover:text-red-400 transition-colors p-1.5 rounded-lg opacity-0 group-hover:opacity-100" title="{{ __('Like') }}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 5.5C7.5.826 2 4.275 2 9.138s4.02 7.454 6.962 9.774C10 19.729 11 20.5 12 20.5" stroke-linecap="round"/><path opacity=".5" d="M12 5.5C16.5.826 22 4.275 22 9.138s-4.02 7.454-6.962 9.774C14 19.729 13 20.5 12 20.5" stroke-linecap="round"/></svg>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- Artists --}}
                @if($artists->count())
                <section>
                    <h2 class="text-lg font-bold text-white mb-4 tracking-tight">{{ __('Artists') }} <span class="text-sm font-normal text-zinc-500">({{ $artists->count() }})</span></h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                        @foreach($artists as $artist)
                        <a href="/artist/{{ $artist->slug }}" class="group text-center p-4 rounded-2xl hover:bg-white/[4%] transition-all">
                            <div class="w-full aspect-square rounded-full overflow-hidden mb-3 mx-auto shadow-lg ring-2 ring-white/[4%] group-hover:ring-red-500/30 transition-all">
                                @if($artist->image)
                                <img src="{{ str_starts_with($artist->image, 'http') ? $artist->image : asset('storage/'.$artist->image) }}" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                <div class="w-full h-full bg-gradient-to-br from-zinc-700 to-zinc-900 flex items-center justify-center">
                                    <span class="text-2xl font-bold text-zinc-500">{{ substr($artist->name, 0, 1) }}</span>
                                </div>
                                @endif
                            </div>
                            <div class="flex items-center justify-center gap-1.5">
                                <p class="text-sm font-medium text-white truncate group-hover:text-red-400 transition-colors">{{ $artist->name }}</p>
                                @if($artist->verified)
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" class="text-blue-400 flex-shrink-0"><path d="M10.081 3.386c.783-1.032 2.31-1.032 3.093 0l.578.762c.302.398.722.68 1.197.806l.952.254c1.174.313 1.607 1.68.768 2.588l-.57.618c-.298.323-.482.73-.526 1.164l-.07.98c-.086 1.211-1.036 2.126-2.265 2.126s-2.179-.915-2.265-2.126l-.07-.98a1.7 1.7 0 0 0-.526-1.164l-.57-.618c-.839-.909-.406-2.275.768-2.588l.952-.254a1.7 1.7 0 0 0 1.197-.806z"/><circle cx="12" cy="18" r="2" opacity=".5"/></svg>
                                @endif
                            </div>
                            <p class="text-xs text-zinc-500 mt-1">{{ number_format($artist->followers_count) }} {{ __('followers') }}</p>
                        </a>
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- Albums --}}
                @if($albums->count())
                <section>
                    <h2 class="text-lg font-bold text-white mb-4 tracking-tight">{{ __('Albums') }} <span class="text-sm font-normal text-zinc-500">({{ $albums->count() }})</span></h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                        @foreach($albums as $album)
                        <a href="/album/{{ $album->slug }}" class="group p-3 rounded-2xl hover:bg-white/[4%] transition-all">
                            <div class="w-full aspect-square rounded-xl overflow-hidden mb-3 shadow-lg ring-2 ring-white/[4%] group-hover:ring-red-500/30 transition-all">
                                @if($album->cover)
                                <img src="{{ str_starts_with($album->cover, 'http') ? $album->cover : asset('storage/'.$album->cover) }}" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                <div class="w-full h-full bg-gradient-to-br from-zinc-700 to-zinc-900 flex items-center justify-center"><x-icon name="music-note" size="28" class="text-zinc-500" /></div>
                                @endif
                            </div>
                            <p class="text-sm font-medium text-white truncate group-hover:text-red-400 transition-colors">{{ $album->title }}</p>
                            <p class="text-xs text-zinc-400 truncate">{{ $album->artist?->name }}@if($album->year) · {{ $album->year }}@endif</p>
                        </a>
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- Genres --}}
                @if($genres->count())
                <section>
                    <h2 class="text-lg font-bold text-white mb-4 tracking-tight">{{ __('Genres') }} <span class="text-sm font-normal text-zinc-500">({{ $genres->count() }})</span></h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach($genres as $genre)
                        <a href="/genre/{{ $genre->slug }}" class="flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold text-white transition-all hover:scale-105 border border-white/[6%] hover:border-white/20"
                            style="background: linear-gradient(135deg, {{ $genre->color ?? '#ef4444' }}20, {{ $genre->color ?? '#ef4444' }}08);">
                            <span class="w-2 h-2 rounded-full" style="background: {{ $genre->color ?? '#ef4444' }};"></span>
                            {{ $genre->name }}
                            <span class="text-xs text-zinc-500 font-normal">({{ $genre->tracks_count }})</span>
                        </a>
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- Playlists --}}
                @if($playlists->count())
                <section>
                    <h2 class="text-lg font-bold text-white mb-4 tracking-tight">{{ __('Playlists') }} <span class="text-sm font-normal text-zinc-500">({{ $playlists->count() }})</span></h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                        @foreach($playlists as $playlist)
                        <a href="/library/playlist/{{ $playlist->slug }}" class="group p-3 rounded-2xl hover:bg-white/[4%] transition-all">
                            <div class="w-full aspect-square rounded-xl overflow-hidden mb-3 shadow-lg ring-2 ring-white/[4%] group-hover:ring-red-500/30 transition-all relative">
                                @if($playlist->cover)
                                <img src="{{ str_starts_with($playlist->cover, 'http') ? $playlist->cover : asset('storage/'.$playlist->cover) }}" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                <div class="w-full h-full bg-gradient-to-br from-zinc-700 to-zinc-900 flex items-center justify-center">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" class="text-zinc-500"><path d="M8.51 2h6.98c.232 0 .41 0 .566.015c1.108.109 2.015.775 2.4 1.672H5.544c.385-.897 1.292-1.563 2.4-1.672C8.098 2 8.276 2 8.51 2" fill="currentColor"/><path fill-rule="evenodd" d="M8.672 7.542h6.656c3.374 0 5.062 0 6.01.987s.724 2.511.278 5.56l-.422 2.892c-.35 2.391-.525 3.587-1.422 4.303s-2.22.716-4.867.716h-5.81c-2.646 0-3.97 0-4.867-.716s-1.072-1.912-1.422-4.303l-.422-2.891c-.447-3.05-.67-4.574.278-5.561s2.636-.987 6.01-.987M12.75 10.5a.75.75 0 0 0-1.5 0v4.378A2.25 2.25 0 1 0 12.75 17v-3.68c.67.543 1.512.93 2.25.93a.75.75 0 0 0 0-1.5c-.305 0-.886-.219-1.416-.69c-.519-.46-.834-1.021-.834-1.56" clip-rule="evenodd" fill="currentColor"/></svg>
                                </div>
                                @endif
                                <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity rounded-xl">
                                    <div class="w-10 h-10 rounded-full bg-white/90 flex items-center justify-center shadow-lg">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="black" class="ml-0.5"><path d="M8 5v14l11-7z"/></svg>
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm font-medium text-white truncate group-hover:text-red-400 transition-colors">{{ $playlist->title }}</p>
                            <p class="text-xs text-zinc-500 truncate">{{ $playlist->tracks_count }} {{ __('tracks') }} · {{ $playlist->user?->name ?? __('Anonymous') }}</p>
                        </a>
                        @endforeach
                    </div>
                </section>
                @endif

            @endif
        </div>
    @endif
</div>
</x-layout>