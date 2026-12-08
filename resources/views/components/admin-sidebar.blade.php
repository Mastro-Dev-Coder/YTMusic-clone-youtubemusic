{{-- Admin Sidebar Component --}}
<aside class="fixed top-0 left-0 h-full z-50 flex flex-col bg-zinc-900 border-r border-zinc-800/50 transition-all duration-300 ease-in-out overflow-hidden"
       :class="sidebarOpen ? 'w-[240px]' : 'w-[72px]'">

    {{-- Logo --}}
    <div class="h-16 flex items-center border-b border-zinc-800/50 flex-shrink-0"
         :class="sidebarOpen ? 'px-5' : 'px-0 justify-center'">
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
            <template x-if="sidebarOpen">
                <div class="whitespace-nowrap">
                    <span class="text-lg font-bold bg-gradient-to-r from-white to-zinc-300 bg-clip-text text-transparent">{{ config('app.name') }}</span>
                    <span class="block text-[10px] text-red-400 font-semibold uppercase tracking-widest -mt-0.5">{{ __('Admin Panel') }}</span>
                </div>
            </template>
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 py-4 overflow-y-auto overflow-x-hidden"
         :class="sidebarOpen ? 'px-3' : 'px-2'">

        {{-- Main --}}
        <template x-if="sidebarOpen">
            <div class="mb-2 px-1">
                <span class="text-[10px] font-semibold text-zinc-600 uppercase tracking-widest">{{ __('Main') }}</span>
            </div>
        </template>
        <div class="space-y-1">
            <a href="/admin" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group {{ request()->routeIs('admin.dashboard') ? 'bg-zinc-800/60 text-white' : '' }}"
               :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
                <x-icon name="dashboard" size="22" class="{{ request()->routeIs('admin.dashboard') ? 'text-red-400' : 'group-hover:text-white' }} flex-shrink-0" />
                <template x-if="sidebarOpen">
                    <span class="text-sm font-medium whitespace-nowrap">{{ __('Dashboard') }}</span>
                </template>
            </a>
        </div>

        {{-- Content --}}
        <template x-if="sidebarOpen">
            <div class="mt-6 mb-2 px-1">
                <span class="text-[10px] font-semibold text-zinc-600 uppercase tracking-widest">{{ __('Content') }}</span>
            </div>
        </template>
        <div class="space-y-1" :class="sidebarOpen ? 'mt-2' : 'mt-6'">
            <a href="/admin/artists" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group {{ request()->routeIs('admin.artists.*') ? 'bg-zinc-800/60 text-white' : '' }}"
               :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
                <x-icon name="users-group" size="22" class="{{ request()->routeIs('admin.artists.*') ? 'text-red-400' : 'group-hover:text-white' }} flex-shrink-0" />
                <template x-if="sidebarOpen">
                    <span class="text-sm font-medium whitespace-nowrap">{{ __('Artists') }}</span>
                </template>
            </a>
            <a href="/admin/albums" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group {{ request()->routeIs('admin.albums.*') ? 'bg-zinc-800/60 text-white' : '' }}"
               :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
                <x-icon name="album" size="22" class="{{ request()->routeIs('admin.albums.*') ? 'text-red-400' : 'group-hover:text-white' }} flex-shrink-0" />
                <template x-if="sidebarOpen">
                    <span class="text-sm font-medium whitespace-nowrap">{{ __('Albums') }}</span>
                </template>
            </a>
            <a href="/admin/tracks" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group {{ request()->routeIs('admin.tracks.*') ? 'bg-zinc-800/60 text-white' : '' }}"
               :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
                <x-icon name="music-note" size="22" class="{{ request()->routeIs('admin.tracks.*') ? 'text-red-400' : 'group-hover:text-white' }} flex-shrink-0" />
                <template x-if="sidebarOpen">
                    <span class="text-sm font-medium whitespace-nowrap">{{ __('Tracks') }}</span>
                </template>
            </a>
            <a href="/admin/genres" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group {{ request()->routeIs('admin.genres.*') ? 'bg-zinc-800/60 text-white' : '' }}"
               :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
                <x-icon name="list" size="22" class="{{ request()->routeIs('admin.genres.*') ? 'text-red-400' : 'group-hover:text-white' }} flex-shrink-0" />
                <template x-if="sidebarOpen">
                    <span class="text-sm font-medium whitespace-nowrap">{{ __('Genres') }}</span>
                </template>
            </a>
        </div>

        {{-- Settings --}}
        <template x-if="sidebarOpen">
            <div class="mt-6 mb-2 px-1">
                <span class="text-[10px] font-semibold text-zinc-600 uppercase tracking-widest">{{ __('Settings') }}</span>
            </div>
        </template>
        <div class="space-y-1" :class="sidebarOpen ? 'mt-2' : 'mt-6'">
            <template x-if="sidebarOpen">
                <div class="{{ request()->routeIs('admin.settings.*') ? 'bg-zinc-800/40 rounded-xl' : '' }}">
                    <a href="/admin/settings/general" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3 {{ request()->routeIs('admin.settings.*') ? 'text-white' : '' }}">
                        <x-icon name="settings" size="22" class="{{ request()->routeIs('admin.settings.*') ? 'text-red-400' : 'group-hover:text-white' }} flex-shrink-0" />
                        <span class="text-sm font-medium whitespace-nowrap">{{ __('Settings') }}</span>
                    </a>
                    <div class="ml-3 space-y-0.5 border-l border-zinc-700/30 pl-3">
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
            </template>
            <template x-if="!sidebarOpen">
                <a href="/admin/settings/general" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-0 justify-center {{ request()->routeIs('admin.settings.*') ? 'bg-zinc-800/60 text-white' : '' }}">
                    <x-icon name="settings" size="22" class="{{ request()->routeIs('admin.settings.*') ? 'text-red-400' : 'group-hover:text-white' }} flex-shrink-0" />
                </a>
            </template>
        </div>

    {{-- Language --}}
    <div class="pt-6 space-y-1" :class="sidebarOpen ? 'px-3' : 'px-0 flex justify-center'">
        <template x-if="sidebarOpen">
            <span class="text-[10px] font-semibold text-zinc-600 uppercase tracking-widest px-1">{{ __('Language') }}</span>
        </template>
        <div :class="sidebarOpen ? 'flex gap-1 px-1 mt-2' : 'flex flex-col gap-1 items-center mt-2'">
            <a href="/language/en" class="flex items-center gap-1.5 text-[11px] px-2.5 py-1 rounded-md transition-colors {{ app()->getLocale() === 'en' ? 'bg-zinc-700/60 text-white font-medium' : 'text-zinc-500 hover:text-zinc-300 hover:bg-zinc-800/40' }}"><span>🇬🇧</span> EN</a>
            <a href="/language/it" class="flex items-center gap-1.5 text-[11px] px-2.5 py-1 rounded-md transition-colors {{ app()->getLocale() === 'it' ? 'bg-zinc-700/60 text-white font-medium' : 'text-zinc-500 hover:text-zinc-300 hover:bg-zinc-800/40' }}"><span>🇮🇹</span> IT</a>
        </div>
    </div>

    {{-- Back to site --}}
    <div class="mt-6 pt-6 border-t border-zinc-800/50 space-y-1">
        <a href="/" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group"
           :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
            <x-icon name="alt-arrow-left" size="22" class="group-hover:text-white flex-shrink-0" />
            <template x-if="sidebarOpen">
                <span class="text-sm font-medium whitespace-nowrap">{{ __('Back to Site') }}</span>
            </template>
        </a>
    </div>
</nav>

    {{-- User --}}
    @auth
    <div class="border-t border-zinc-800/50 flex-shrink-0 transition-all duration-300"
         :class="sidebarOpen ? 'p-3' : 'p-2'">
        <div class="flex items-center gap-3 py-2 rounded-xl hover:bg-zinc-800/60 transition-all cursor-pointer group"
             :class="sidebarOpen ? 'px-2' : 'px-0 justify-center'">
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-sm font-bold flex-shrink-0 ring-2 ring-zinc-700/50 overflow-hidden">
                @if(auth()->user()->avatar)
                <img src="/storage/{{ auth()->user()->avatar }}" class="w-full h-full object-cover">
                @else
                {{ substr(auth()->user()->name, 0, 1) }}
                @endif
            </div>
            <template x-if="sidebarOpen">
                <div class="flex items-center gap-2 min-w-0 flex-1">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-zinc-500 truncate">{{ __('Administrator') }}</p>
                    </div>
                    <form method="POST" action="/logout" class="flex-shrink-0">
                        @csrf
                        <button type="submit" class="text-zinc-600 hover:text-red-400 transition-colors p-1 rounded-lg hover:bg-zinc-700/50" title="{{ __('Sign Out') }}">
                            <x-icon name="logout" size="18" />
                        </button>
                    </form>
                </div>
            </template>
        </div>
    </div>
    @endauth
</aside>
