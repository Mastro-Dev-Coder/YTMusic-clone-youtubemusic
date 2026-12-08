<x-layout title="{{ __('Profile') }} - {{ config('app.name') }}">
    @php
        $heroColor = $featuredGenre['color'] ?? '#ef4444';
        $avatarUrl = $user->avatar ? asset('storage/' . $user->avatar) : null;
        $coverUrl = $coverUrl ?? null;
        $initial = strtoupper(substr($user->name, 0, 1));
    @endphp

    @push('styles')
        <style>
            #main-header {
                background: transparent !important;
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
                transition: background 0.3s ease, backdrop-filter 0.3s ease !important;
            }
            #main-header.header-solid {
                background: rgba(9, 9, 11, 0.85) !important;
                backdrop-filter: blur(24px) !important;
                -webkit-backdrop-filter: blur(24px) !important;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var h = document.getElementById('main-header');
                if (!h) return;
                function u() { h.classList.toggle('header-solid', window.scrollY > 80); }
                window.addEventListener('scroll', u, { passive: true });
                u();
            });
        </script>
    @endpush

    {{-- Hero --}}
    <div class="relative -mt-16 mb-6 pt-52 md:pt-56">
        @if ($coverUrl)
            <div class="absolute inset-0">
                <img src="{{ $coverUrl }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/70 to-zinc-950/30"></div>
            </div>
        @else
            <div class="absolute inset-0 opacity-[0.12]"
                style="background: linear-gradient(135deg, {{ $heroColor }} 0%, {{ $heroColor }}88 40%, transparent 70%)">
            </div>
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-zinc-950/30 to-zinc-950"></div>
        @endif

        <div class="relative px-4 md:px-6 lg:px-8 pb-6">
            <div class="flex items-end justify-between pt-8">
                <div class="flex items-end gap-5">
                    <div class="w-20 h-20 md:w-28 md:h-28 rounded-full overflow-hidden ring-4 ring-white/[10%] shadow-2xl flex-shrink-0 -mb-12 md:-mb-14">
                        @if ($avatarUrl)
                            <img src="{{ $avatarUrl }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-2xl md:text-4xl font-bold text-white">{{ $initial }}</div>
                        @endif
                    </div>
                    <div class="min-w-0 pb-1">
                        <h1 class="text-2xl md:text-4xl font-bold text-white truncate drop-shadow-lg">{{ $user->name }}</h1>
                        @if ($user->username)
                            <p class="text-sm text-zinc-400 mt-0.5">{{ '@' }}{{ $user->username }}</p>
                        @endif
                    </div>
                </div>
                <a href="{{ route('profile.edit') }}"
                    class="flex-shrink-0 inline-flex items-center gap-1.5 text-xs font-semibold bg-white text-black rounded-full px-4 py-2 hover:bg-zinc-200 shadow-lg transition-all mb-2">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 3a2.85 2.85 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    {{ __('Profile Settings') }}
                </a>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="px-4 md:px-6 lg:px-8 mt-14 md:mt-16 mb-10">
        <div class="flex items-center gap-6 md:gap-8 overflow-x-auto pb-1">
            <div class="flex items-center gap-2 text-sm text-zinc-400">
                <span class="text-lg font-bold text-white">{{ $likedCount }}</span>
                <span>{{ __('Likes') }}</span>
            </div>
            <div class="w-px h-5 bg-zinc-800/60 flex-shrink-0"></div>
            <div class="flex items-center gap-2 text-sm text-zinc-400">
                <span class="text-lg font-bold text-white">{{ $totalMinutesFormatted }}</span>
                <span>{{ __('minutes') }}</span>
            </div>
            <div class="w-px h-5 bg-zinc-800/60 flex-shrink-0"></div>
            <div class="flex items-center gap-2 text-sm text-zinc-400">
                <span class="text-lg font-bold text-white">{{ $playlistCount }}</span>
                <span>{{ __('playlists') }}</span>
            </div>
            <div class="w-px h-5 bg-zinc-800/60 flex-shrink-0"></div>
            <div class="flex items-center gap-2 text-sm text-zinc-400">
                <span class="text-lg font-bold text-white">{{ $topArtists->count() >= 10 ? '10' : $topArtists->count() }}</span>
                <span>{{ __('Artists') }}</span>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div class="px-4 md:px-6 lg:px-8 space-y-12 pb-10">

        {{-- Mix Personale --}}
        @if ($topPlayedTracks->isNotEmpty())
            <section>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Personal Mix') }}</h2>
                    <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
                </div>
                <x-carousel>
                    @foreach ($topPlayedTracks as $track)
                        <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                            <x-track-card :track="$track" />
                        </div>
                    @endforeach
                </x-carousel>
            </section>
        @endif

        {{-- Brani Recenti --}}
        @if ($recentTracks->isNotEmpty())
            <section>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Recently Added') }}</h2>
                    <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">{{ __('Show all') }}</a>
                </div>
                <x-carousel>
                    @foreach ($recentTracks as $track)
                        <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                            <x-track-card :track="$track" />
                        </div>
                    @endforeach
                </x-carousel>
            </section>
        @endif

        {{-- Artisti più ascoltati --}}
        @if ($topArtists->isNotEmpty())
            <section>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Top Artists') }}</h2>
                </div>
                <x-carousel>
                    @foreach ($topArtists as $item)
                        <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                            <x-artist-card :artist="$item['artist']" />
                        </div>
                    @endforeach
                </x-carousel>
            </section>
        @endif

        {{-- Generi preferiti --}}
        @if ($topGenres->isNotEmpty())
            <section>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight">{{ __('Favorite Genres') }}</h2>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($topGenres as $item)
                        <a href="/genre/{{ $item['genre']->slug }}"
                            class="group inline-flex items-center gap-2.5 px-4 py-2.5 rounded-full text-sm font-medium text-zinc-300 hover:text-white transition-all border border-white/[4%] hover:border-white/15"
                            style="background: linear-gradient(135deg, {{ $item['genre']->color }}15, transparent);">
                            <span class="w-2 h-2 rounded-full group-hover:scale-125 transition-transform" style="background: {{ $item['genre']->color }}"></span>
                            {{ $item['genre']->name }}
                            <span class="text-xs text-zinc-600">{{ $item['count'] }} {{ __('tracks') }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

    </div>
</x-layout>