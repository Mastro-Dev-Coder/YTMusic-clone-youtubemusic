<x-admin-layout title="Manage Tracks - Admin" header-title="Tracks" :header-subtitle="$tracks->total() . ' ' . __('total tracks')">

<x-slot name="headerActions">
<a href="/admin/tracks/create" class="flex items-center gap-2 bg-white text-black font-semibold px-4 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors">
    <x-icon name="add-circle" size="16" />
    {{ __('Add Track') }}
</a>
</x-slot>
<div class="p-4 md:p-6 lg:p-8 space-y-6">
    @if(session('success'))
    <div class="bg-green-500/10 border border-green-500/30 rounded-xl p-4 text-green-400 text-sm flex items-center gap-2">
        <x-icon name="check-circle" size="18" />
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-zinc-800/50">
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Track') }}</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Artist') }}</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Album') }}</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Plays') }}</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Duration') }}</th>
                        <th class="text-right px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tracks as $track)
                    <tr class="border-b border-zinc-800/20 hover:bg-zinc-800/30 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if($track->cover ?? $track->album?->cover)
                                <img src="{{ asset('storage/' . $track->cover) ?? $track->album?->cover }}" class="w-10 h-10 rounded-lg object-cover">
                                @else
                                <div class="w-10 h-10 rounded-lg bg-zinc-800 flex items-center justify-center flex-shrink-0"><x-icon name="music-note" size="18" class="text-zinc-600" /></div>
                                @endif
                                <div>
                                    <p class="text-sm font-medium">{{ $track->title }}</p>
                                    @if($track->is_explicit)
                                    <span class="bg-zinc-800 text-zinc-400 text-[10px] font-bold px-1 py-0.5 rounded">Explicit</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-zinc-400">{{ $track->artist->name }}</td>
                        <td class="px-4 py-3 text-sm text-zinc-400">{{ $track->album?->title ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-zinc-400">{{ number_format($track->plays_count / 1000000, 1) }}M</td>
                        <td class="px-4 py-3 text-sm text-zinc-400">{{ $track->duration_formatted }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="/admin/tracks/{{ $track->slug }}/edit" class="text-xs text-zinc-400 hover:text-white px-2 py-1 rounded bg-zinc-800 hover:bg-zinc-700 transition-colors">{{ __('Edit') }}</a>
                                <form method="POST" action="/admin/tracks/{{ $track->slug }}" onsubmit="return confirm('{{ __('Delete this track?') }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-red-400 hover:text-red-300 px-2 py-1 rounded bg-zinc-800 hover:bg-zinc-700 transition-colors">{{ __('Delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-center">{{ $tracks->links() }}</div>
</div>
</x-admin-layout>
