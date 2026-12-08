<x-admin-layout title="Admin Dashboard - {{ config('app.name') }}" header-title="Dashboard" header-subtitle="{{ __('Manage your music platform') }}">
<div class="p-4 md:p-6 lg:p-8 space-y-8">
    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach([
            ['label' => 'Artists', 'value' => $stats['artists'], 'icon' => 'user-circle'],
            ['label' => 'Albums', 'value' => $stats['albums'], 'icon' => 'disc'],
            ['label' => 'Tracks', 'value' => $stats['tracks'], 'icon' => 'music-note'],
            ['label' => 'Genres', 'value' => $stats['genres'], 'icon' => 'settings'],
            ['label' => 'Users', 'value' => $stats['users'], 'icon' => 'users-group'],
            ['label' => 'Total Plays', 'value' => number_format($stats['total_plays'] / 1000000, 1) . 'M', 'icon' => 'play'],
        ] as $stat)
        <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-4 hover:border-zinc-700/50 transition-all">
            <div class="w-10 h-10 bg-red-500/10 rounded-xl flex items-center justify-center mb-3 border border-red-500/20">
                <x-icon :name="$stat['icon']" size="20" class="text-red-400" />
            </div>
            <p class="text-2xl font-bold">{{ $stat['value'] }}</p>
            <p class="text-xs text-zinc-500 mt-1">{{ $stat['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Quick Links --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="/admin/artists" class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-4 hover:bg-zinc-800/50 hover:border-zinc-700/50 transition-all group">
            <div class="w-10 h-10 bg-red-500/10 rounded-xl flex items-center justify-center mb-3 border border-red-500/20">
                <x-icon name="user-circle" size="20" class="text-red-400" />
            </div>
            <h3 class="text-sm font-bold group-hover:text-red-400 transition-colors">{{ __('Manage Artists') }}</h3>
        </a>
        <a href="/admin/albums" class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-4 hover:bg-zinc-800/50 hover:border-zinc-700/50 transition-all group">
            <div class="w-10 h-10 bg-red-500/10 rounded-xl flex items-center justify-center mb-3 border border-red-500/20">
                <x-icon name="disc" size="20" class="text-red-400" />
            </div>
            <h3 class="text-sm font-bold group-hover:text-red-400 transition-colors">{{ __('Manage Albums') }}</h3>
        </a>
        <a href="/admin/tracks" class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-4 hover:bg-zinc-800/50 hover:border-zinc-700/50 transition-all group">
            <div class="w-10 h-10 bg-red-500/10 rounded-xl flex items-center justify-center mb-3 border border-red-500/20">
                <x-icon name="music-note" size="20" class="text-red-400" />
            </div>
            <h3 class="text-sm font-bold group-hover:text-red-400 transition-colors">{{ __('Manage Tracks') }}</h3>
        </a>
        <a href="/admin/genres" class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-4 hover:bg-zinc-800/50 hover:border-zinc-700/50 transition-all group">
            <div class="w-10 h-10 bg-red-500/10 rounded-xl flex items-center justify-center mb-3 border border-red-500/20">
                <x-icon name="settings" size="20" class="text-red-400" />
            </div>
            <h3 class="text-sm font-bold group-hover:text-red-400 transition-colors">{{ __('Manage Genres') }}</h3>
        </a>
    </div>

    {{-- Recent & Top Tracks --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl overflow-hidden">
            <div class="p-4 border-b border-zinc-800/50 flex items-center gap-2">
                <x-icon name="clock" size="16" class="text-zinc-500" />
                <h2 class="text-sm font-bold">{{ __('Recent Tracks') }}</h2>
            </div>
            @foreach($recentTracks as $track)
            <div class="flex items-center gap-3 px-4 py-2.5 border-b border-zinc-800/20 last:border-b-0 hover:bg-zinc-800/30 transition-colors">
                <span class="text-xs text-zinc-500 w-6">{{ $loop->iteration }}</span>
                @if($track->cover ?? $track->album?->cover)
                <img src="{{ $track->cover ?? $track->album?->cover }}" class="w-8 h-8 rounded-lg object-cover">
                @else
                <div class="w-8 h-8 rounded-lg bg-zinc-800 flex items-center justify-center flex-shrink-0"><x-icon name="music-note" size="14" class="text-zinc-600" /></div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-medium text-white truncate">{{ $track->title }}</p>
                    <p class="text-[10px] text-zinc-500 truncate">{{ $track->artist->name }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl overflow-hidden">
            <div class="p-4 border-b border-zinc-800/50 flex items-center gap-2">
                <x-icon name="star" size="16" class="text-zinc-500" />
                <h2 class="text-sm font-bold">{{ __('Most Played') }}</h2>
            </div>
            @foreach($topTracks as $track)
            <div class="flex items-center gap-3 px-4 py-2.5 border-b border-zinc-800/20 last:border-b-0 hover:bg-zinc-800/30 transition-colors">
                <span class="text-xs text-zinc-500 w-6">{{ $loop->iteration }}</span>
                @if($track->cover ?? $track->album?->cover)
                <img src="{{ $track->cover ?? $track->album?->cover }}" class="w-8 h-8 rounded-lg object-cover">
                @else
                <div class="w-8 h-8 rounded-lg bg-zinc-800 flex items-center justify-center flex-shrink-0"><x-icon name="music-note" size="14" class="text-zinc-600" /></div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-medium text-white truncate">{{ $track->title }}</p>
                    <p class="text-[10px] text-zinc-500 truncate">{{ $track->artist->name }}</p>
                </div>
                <span class="text-[10px] text-zinc-600">{{ number_format($track->plays_count / 1000000, 1) }}M</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
</x-admin-layout>
