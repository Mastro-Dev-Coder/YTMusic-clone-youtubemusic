<aside id="sidebar"
    class="fixed top-0 left-0 h-full w-[220px] bg-[#18181b] border-r border-white/[5%] z-40 flex flex-col overflow-hidden">

    {{-- Logo --}}
    <div class="h-16 flex items-center justify-between px-5 border-b border-white/[5%] flex-shrink-0">
        <a href="/" class="flex items-center gap-2.5 min-w-0">
            @if (config('app.logo'))
                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 overflow-hidden">
                    <img src="/storage/{{ config('app.logo') }}" alt="{{ config('app.name') }}"
                        class="w-full h-full object-contain">
                </div>
            @else
                <div
                    class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center flex-shrink-0 shadow-lg shadow-red-500/20">
                    <x-icon name="play" :size="14" class="text-white ml-0.5" />
                </div>
            @endif
            <span
                class="text-[18px] font-bold text-white tracking-tight font-sans">{{ config('app.name', 'Music') }}</span>
        </a>
        <button id="sidebar-toggle"
            class="w-8 h-8 rounded-full flex items-center justify-center text-zinc-400 hover:text-white hover:bg-zinc-800/50 transition-all"
            title="Toggle sidebar">
            <x-icon name="chevron-left" :size="18" />
        </button>
    </div>

    {{-- Search --}}
    <div class="px-4 pt-4 pb-2 flex-shrink-0">
        <a href="/search"
            class="flex items-center gap-2.5 h-9 px-3 rounded-lg bg-[#27272a] text-zinc-400 hover:text-zinc-200 transition-colors">
            <x-icon name="magnifer" :size="16" class="flex-shrink-0" />
            <span class="text-sm truncate">{{ __('Search...') }}</span>
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-4 py-2 space-y-6 custom-scrollbar">
        {{-- Menu --}}
        <div>
            <p class="text-[10px] font-medium text-zinc-500 uppercase tracking-wide mb-2.5 px-1">{{ __('Menu') }}</p>
            <div class="space-y-0.5">
@php
    $currentPath = request()->path();
    $menuItems = [
        ['route' => '/', 'icon' => 'home', 'label' => __('Home')],
        ['route' => '/browse', 'icon' => 'compass', 'label' => __('Discover')],
    ];
    if (config('app.enable_likes') === 'true') {
        $menuItems[] = ['route' => '/library/liked', 'icon' => 'heart', 'label' => __('Likes')];
    }
    if (config('app.enable_podcast') === 'true') {
        $menuItems[] = ['route' => '/podcast', 'icon' => 'microphone', 'label' => __('Podcast')];
    }
    if (config('app.enable_radio') === 'true') {
        $menuItems[] = ['route' => '/radio', 'icon' => 'radio', 'label' => __('Radio')];
    }
    $menuItems[] = ['route' => '/profile', 'icon' => 'user', 'label' => __('Profile')];
@endphp
                @foreach ($menuItems as $item)
                    @php
                        $itemPath = ltrim($item['route'], '/');
                        $isActive = $itemPath === '' ? in_array(request()->path(), ['', '/']) : request()->is($itemPath);
                    @endphp
                    <a href="{{ $item['route'] }}"
                        class="relative flex items-center gap-3 h-10 px-3 rounded-lg transition-all duration-200 group {{ $isActive ? 'text-white bg-white/[6%]' : 'text-zinc-400 hover:text-white hover:bg-white/[3%]' }}">
                        @if ($isActive)
                            <span
                                class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-5 bg-red-500 rounded-r-full"></span>
                        @endif
                        <x-icon name="{{ $item['icon'] }}" :size="20"
                            class="{{ $isActive ? 'text-white' : 'text-zinc-400 group-hover:text-white' }}" />
                        <span class="text-[13px] font-medium truncate">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Admin --}}
        @auth
            @if (auth()->user()->isAdmin())
                <div class="pt-4">
                    <p class="text-[10px] font-medium text-zinc-500 uppercase tracking-wide mb-2.5 px-1">{{ __('Admin') }}</p>
                    <div class="space-y-0.5">
                        @php $isAdminActive = request()->is('admin*'); @endphp
                        <a href="/admin"
                            class="relative flex items-center gap-3 h-10 px-3 rounded-lg transition-all duration-200 group {{ $isAdminActive ? 'text-white bg-white/[6%]' : 'text-zinc-400 hover:text-white hover:bg-white/[3%]' }}">
                            @if ($isAdminActive)
                                <span class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-5 bg-red-500 rounded-r-full"></span>
                            @endif
                            <x-icon name="settings" :size="20" class="{{ $isAdminActive ? 'text-white' : 'text-zinc-400 group-hover:text-white' }}" />
                            <span class="text-[13px] font-medium truncate">{{ __('Admin Panel') }}</span>
                        </a>
                    </div>
                </div>
            @endif
        @endauth

        {{-- Most Played --}}
        @if (config('app.enable_friends_room') === 'true')
        @php
            $sidebarTracks = \App\Models\Track::with('artist')->orderByDesc('plays_count')->take(5)->get();
        @endphp
        <div>
            <p class="text-[10px] font-medium text-zinc-500 uppercase tracking-wide mb-2.5 px-1">{{ __('Most Played') }}</p>
            <div class="space-y-1">
                @foreach ($sidebarTracks as $st)
                    @php
                        $std = json_encode(['id' => $st->id, 'title' => $st->title, 'artist' => $st->artist->name, 'cover' => $st->cover, 'file_path' => $st->file_path, 'duration' => $st->duration, 'duration_formatted' => $st->duration_formatted, 'is_explicit' => $st->is_explicit], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                        $stc = $st->cover ?? ($st->album?->cover ?? null);
                        $colors = ['from-red-500 to-orange-500', 'from-purple-500 to-pink-500', 'from-blue-500 to-teal-500', 'from-green-500 to-emerald-500', 'from-yellow-500 to-red-500'];
                    @endphp
                    <div data-track='{{ $std }}' onclick="queueTrackFromCard(this)"
                        class="flex items-center gap-2.5 px-2 py-2.5 rounded-lg bg-zinc-700/70 backdrop-blur-lg hover:bg-white/[5%] transition-colors group cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br {{ $colors[$loop->index % 5] }} flex items-center justify-center text-[10px] font-bold text-white flex-shrink-0 shadow-md overflow-hidden">
                            {{ substr($st->title, 0, 1) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[12px] font-medium text-zinc-200 truncate leading-tight">{{ $st->title }}</p>
                            <p class="text-[10px] text-zinc-500 truncate">{{ $st->artist->name }}</p>
                        </div>
                        <button class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center flex-shrink-0 transition-all group-hover:bg-white/15">
                            <x-icon name="play" :size="10" class="text-white ml-0.5" />
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </nav>

    {{-- Language --}}
    <div class="flex-shrink-0 px-4 pb-3">
        <p class="text-[10px] font-medium text-zinc-500 uppercase tracking-wide mb-2 px-1">{{ __('Language') }}</p>
        <div class="flex gap-1 px-1">
            <a href="/language/en" class="flex items-center gap-1.5 text-[11px] px-2.5 py-1 rounded-md transition-colors {{ app()->getLocale() === 'en' ? 'bg-white/10 text-white font-medium' : 'text-zinc-500 hover:text-zinc-300 hover:bg-white/[4%]' }}"><span>🇬🇧</span> EN</a>
            <a href="/language/it" class="flex items-center gap-1.5 text-[11px] px-2.5 py-1 rounded-md transition-colors {{ app()->getLocale() === 'it' ? 'bg-white/10 text-white font-medium' : 'text-zinc-500 hover:text-zinc-300 hover:bg-white/[4%]' }}"><span>🇮🇹</span> IT</a>
        </div>
    </div>

    {{-- Your Account --}}
    @auth
        <div class="flex-shrink-0 p-4 border-t border-white/[5%]">
            <p class="text-[10px] font-medium text-zinc-500 uppercase tracking-wide mb-2.5 px-1">Your Account</p>
            <a href="/profile"
                class="flex items-center gap-3 px-2 py-2 rounded-lg hover:bg-white/[5%] transition-colors group">
                <div
                    class="w-10 h-10 rounded-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-sm font-bold text-white flex-shrink-0 overflow-hidden shadow-md group-hover:shadow-lg transition-shadow">
                    @if (auth()->user()->avatar)
                        <img src="/storage/{{ auth()->user()->avatar }}" class="w-full h-full object-cover">
                    @else
                        {{ substr(auth()->user()->name, 0, 1) }}
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-[13px] font-medium text-white truncate leading-tight">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-zinc-500 truncate">{{ auth()->user()->email }}</p>
                </div>
            </a>
        </div>
    @endauth
</aside>
