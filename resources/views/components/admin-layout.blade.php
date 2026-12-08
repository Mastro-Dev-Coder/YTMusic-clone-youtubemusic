@props([
    'title' => __('Admin Panel') . ' - ' . config('app.name'),
    'headerTitle' => __('Admin Panel'),
    'headerSubtitle' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="{{ url()->current() }}">

    @if(config('app.favicon'))
    <link rel="icon" type="image/png" sizes="32x32" href="/storage/{{ config('app.favicon') }}">
    <link rel="apple-touch-icon" href="/storage/{{ config('app.favicon') }}">
    @else
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ef4444'><path d='M9 18V5l12-2v13'/><circle cx='6' cy='18' r='3'/><circle cx='18' cy='16' r='3'/></svg>">
    @endif

    @vite(['resources/css/app.css', 'resources/js/admin.js'])
    <style>
        .admin-layout { display: flex; min-height: 100vh; }
        .admin-sidebar {
            position: fixed; top: 0; left: 0; height: 100vh; z-index: 50;
            width: 240px;
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .admin-sidebar.collapsed { width: 72px; }
        .admin-main {
            flex: 1; display: flex; flex-direction: column; min-height: 100vh;
            margin-left: 240px;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .admin-main.sidebar-collapsed { margin-left: 72px; }
        @media (max-width: 767px) {
            .admin-sidebar { transform: translateX(-100%); width: 260px; }
            .admin-sidebar.mobile-open { transform: translateX(0); }
            .admin-main, .admin-main.sidebar-collapsed { margin-left: 0 !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-zinc-950 text-white antialiased">
    <div class="admin-layout">

        {{-- Sidebar --}}
        <aside class="admin-sidebar bg-zinc-900 border-r border-zinc-800/50 flex flex-col overflow-hidden">

            {{-- Logo --}}
            <div class="h-16 flex items-center border-b border-zinc-800/50 flex-shrink-0 px-5">
                <a href="/admin" class="flex items-center gap-3 min-w-0">
                    @if(config('app.logo'))
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 overflow-hidden">
                        <img src="/storage/{{ config('app.logo') }}" class="w-full h-full object-contain" alt="{{ config('app.name') }}">
                    </div>
                    @else
                    <div class="w-9 h-9 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-red-500/20">
                        <x-icon name="music-note" size="18" class="text-white" />
                    </div>
                    @endif
                    <div class="overflow-hidden whitespace-nowrap transition-all duration-300">
                        <span class="text-lg font-bold bg-gradient-to-r from-white to-zinc-300 bg-clip-text text-transparent">{{ config('app.name') }}</span>
                        <span class="block text-[10px] text-red-400 font-semibold uppercase tracking-widest -mt-0.5">{{ __('Admin Panel') }}</span>
                    </div>
                </a>
            </div>

            {{-- Nav --}}
            <nav class="flex-1 py-4 px-2 overflow-y-auto overflow-x-hidden">

                {{-- Section: Main --}}
                <div class="mb-1 px-1">
                    <span class="text-[10px] font-semibold text-zinc-600 uppercase tracking-widest">{{ __('Main') }}</span>
                </div>
                <a href="/admin" class="flex items-center gap-3 h-10 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group mb-1 px-3 {{ request()->routeIs('admin.dashboard') ? 'bg-zinc-800/60 text-white' : '' }}">
                    <x-icon name="dashboard" size="22" class="{{ request()->routeIs('admin.dashboard') ? 'text-red-400' : 'group-hover:text-white' }} flex-shrink-0" />
                    <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300">{{ __('Dashboard') }}</span>
                </a>

                {{-- Section: Content --}}
                <div class="mt-6 px-1">
                    <span class="text-[10px] font-semibold text-zinc-600 uppercase tracking-widest">{{ __('Content') }}</span>
                </div>
                <div class="space-y-0.5">
                    <a href="/admin/artists" class="flex items-center gap-3 h-10 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3 {{ request()->routeIs('admin.artists.*') ? 'bg-zinc-800/60 text-white' : '' }}">
                        <x-icon name="users-group" size="22" class="{{ request()->routeIs('admin.artists.*') ? 'text-red-400' : 'group-hover:text-white' }} flex-shrink-0" />
                        <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300">{{ __('Artists') }}</span>
                    </a>
                    <a href="/admin/albums" class="flex items-center gap-3 h-10 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3 {{ request()->routeIs('admin.albums.*') ? 'bg-zinc-800/60 text-white' : '' }}">
                        <x-icon name="album" size="22" class="{{ request()->routeIs('admin.albums.*') ? 'text-red-400' : 'group-hover:text-white' }} flex-shrink-0" />
                        <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300">{{ __('Albums') }}</span>
                    </a>
                    <a href="/admin/tracks" class="flex items-center gap-3 h-10 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3 {{ request()->routeIs('admin.tracks.*') ? 'bg-zinc-800/60 text-white' : '' }}">
                        <x-icon name="music-note" size="22" class="{{ request()->routeIs('admin.tracks.*') ? 'text-red-400' : 'group-hover:text-white' }} flex-shrink-0" />
                        <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300">{{ __('Tracks') }}</span>
                    </a>
                    <a href="/admin/genres" class="flex items-center gap-3 h-10 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3 {{ request()->routeIs('admin.genres.*') ? 'bg-zinc-800/60 text-white' : '' }}">
                        <x-icon name="list" size="22" class="{{ request()->routeIs('admin.genres.*') ? 'text-red-400' : 'group-hover:text-white' }} flex-shrink-0" />
                        <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300">{{ __('Genres') }}</span>
                    </a>
                </div>

                {{-- Section: Settings --}}
                <div class="mt-6 px-1">
                    <span class="text-[10px] font-semibold text-zinc-600 uppercase tracking-widest">{{ __('Settings') }}</span>
                </div>
                <div class="space-y-0.5">
                    <div data-settings-group class="{{ request()->routeIs('admin.settings.*') ? 'bg-zinc-800/40 rounded-xl' : '' }}">
                        <button data-settings-toggle onclick="toggleSettings(this)"
                            class="flex items-center gap-3 h-10 w-full rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3 {{ request()->routeIs('admin.settings.*') ? 'text-white' : '' }}">
                            <x-icon name="settings" size="22" class="{{ request()->routeIs('admin.settings.*') ? 'text-red-400' : 'group-hover:text-white' }} flex-shrink-0" />
                            <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300 flex-1 text-left">{{ __('Settings') }}</span>
                            <x-icon name="round-alt-arrow-down" size="16" class="transition-transform duration-200" data-settings-chevron />
                        </button>
                        <div data-settings-submenu class="ml-3 space-y-0.5 border-l border-zinc-700/30 pl-3 mt-0.5 {{ request()->routeIs('admin.settings.*') ? '' : 'hidden' }}">
                            <a href="/admin/settings/general" class="flex items-center gap-3 h-9 rounded-lg text-zinc-500 hover:text-white hover:bg-zinc-800/40 transition-all duration-200 group px-3 text-sm {{ request()->routeIs('admin.settings.general') ? 'text-red-400 bg-zinc-800/30' : '' }}">
                                {{ __('General') }}
                            </a>
                            <a href="/admin/settings/seo" class="flex items-center gap-3 h-9 rounded-lg text-zinc-500 hover:text-white hover:bg-zinc-800/40 transition-all duration-200 group px-3 text-sm {{ request()->routeIs('admin.settings.seo') ? 'text-red-400 bg-zinc-800/30' : '' }}">
                                {{ __('SEO') }}
                            </a>
                            <a href="/admin/settings/branding" class="flex items-center gap-3 h-9 rounded-lg text-zinc-500 hover:text-white hover:bg-zinc-800/40 transition-all duration-200 group px-3 text-sm {{ request()->routeIs('admin.settings.branding') ? 'text-red-400 bg-zinc-800/30' : '' }}">
                                {{ __('Branding') }}
                            </a>
                            <a href="/admin/settings/features" class="flex items-center gap-3 h-9 rounded-lg text-zinc-500 hover:text-white hover:bg-zinc-800/40 transition-all duration-200 group px-3 text-sm {{ request()->routeIs('admin.settings.features') ? 'text-red-400 bg-zinc-800/30' : '' }}">
                                {{ __('Features') }}
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Back --}}
                <div class="mt-6 pt-5 border-t border-zinc-800/50">
                    <a href="/" class="flex items-center gap-3 h-10 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3">
                        <x-icon name="alt-arrow-left" size="22" class="group-hover:text-white flex-shrink-0" />
                        <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300">{{ __('Back to Site') }}</span>
                    </a>
                </div>
            </nav>

            {{-- User --}}
            @auth
            <div class="border-t border-zinc-800/50 flex-shrink-0 p-3">
                <div class="flex items-center gap-3 py-2 rounded-xl hover:bg-zinc-800/60 transition-all cursor-pointer px-2">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-sm font-bold flex-shrink-0 ring-2 ring-zinc-700/50 overflow-hidden">
                        @if(auth()->user()->avatar)
                        <img src="/storage/{{ auth()->user()->avatar }}" class="w-full h-full object-cover">
                        @else
                        {{ substr(auth()->user()->name, 0, 1) }}
                        @endif
                    </div>
                    <div class="overflow-hidden transition-all duration-300 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-zinc-500 truncate">{{ __('Administrator') }}</p>
                    </div>
                    <div class="flex-shrink-0">
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit" class="text-zinc-600 hover:text-red-400 transition-colors p-1 rounded-lg hover:bg-zinc-700/50" title="{{ __('Sign Out') }}">
                                <x-icon name="logout" size="18" />
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endauth
        </aside>

        <div class="admin-mobile-overlay fixed inset-0 bg-black/60 z-40 md:hidden" style="display:none"></div>

        {{-- Main content --}}
        <div class="admin-main">

            {{-- Header --}}
            <header class="sticky top-0 z-30 bg-zinc-950/80 backdrop-blur-2xl border-b border-zinc-800/40 h-16 flex items-center px-4 md:px-6 flex-shrink-0">
                <button class="admin-toggle-sidebar w-9 h-9 rounded-xl bg-zinc-800/50 flex items-center justify-center text-zinc-400 hover:text-white hover:bg-zinc-700/60 transition-all duration-200 mr-4 flex-shrink-0">
                    <x-icon name="menu-2" size="20" />
                </button>
                @php
                $pageIcon = match(true) {
                    request()->routeIs('admin.dashboard') => 'dashboard',
                    request()->routeIs('admin.artists.*') => 'users-group',
                    request()->routeIs('admin.albums.*') => 'album',
                    request()->routeIs('admin.tracks.*') => 'music-note',
                    request()->routeIs('admin.genres.*') => 'list',
                    request()->routeIs('admin.settings.features') => 'compass',
                    request()->routeIs('admin.settings.*') => 'settings',
                    default => 'home',
                };
                @endphp
                <div class="w-9 h-9 bg-red-500/10 rounded-xl flex items-center justify-center mr-3 flex-shrink-0 border border-red-500/20">
                    <x-icon :name="$pageIcon" size="18" class="text-red-400" />
                </div>
                <div class="flex-1 min-w-0">
                    <h1 class="text-sm font-bold text-white truncate">{{ $headerTitle }}</h1>
                    @if($headerSubtitle)
                    <p class="text-xs text-zinc-500 mt-0.5 truncate">{{ $headerSubtitle }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    {{-- Language --}}
                    <div class="flex items-center gap-0.5 mr-2">
                        <a href="/language/en" class="flex items-center gap-1 px-2 py-1.5 rounded-lg text-xs transition-colors {{ app()->getLocale() === 'en' ? 'bg-zinc-800/80 text-white' : 'text-zinc-500 hover:text-zinc-300 hover:bg-zinc-800/40' }}"><span>🇬🇧</span></a>
                        <a href="/language/it" class="flex items-center gap-1 px-2 py-1.5 rounded-lg text-xs transition-colors {{ app()->getLocale() === 'it' ? 'bg-zinc-800/80 text-white' : 'text-zinc-500 hover:text-zinc-300 hover:bg-zinc-800/40' }}"><span>🇮🇹</span></a>
                    </div>
                    {{-- User --}}
                    @auth
                    <a href="/admin" class="flex items-center gap-2 py-1 pl-1.5 pr-3 rounded-full hover:bg-zinc-800/60 transition-all">
                        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-xs font-bold overflow-hidden">
                            @if(auth()->user()->avatar)
                            <img src="/storage/{{ auth()->user()->avatar }}" class="w-full h-full object-cover">
                            @else
                            {{ substr(auth()->user()->name, 0, 1) }}
                            @endif
                        </div>
                        <span class="text-sm text-zinc-300 font-medium hidden sm:inline">{{ auth()->user()->name }}</span>
                    </a>
                    @endauth
                    {{ $headerActions ?? '' }}
                </div>
            </header>

            {{-- Page content --}}
            <main class="flex-1 overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
