<x-admin-layout title="Manage {{ __('Artist') }}s - Admin" header-title="{{ __('Artist') }}s" :header-subtitle="$artists->total() . ' ' . __('total artists')">

<x-slot name="headerActions">
<a href="/admin/artists/create" class="flex items-center gap-2 bg-white text-black font-semibold px-4 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors">
    <x-icon name="add-circle" size="16" />
    {{ __('Add Artist') }}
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
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Artist') }}</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Tracks') }}</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Followers') }}</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Verified') }}</th>
                        <th class="text-right px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($artists as $artist)
                    <tr class="border-b border-zinc-800/20 hover:bg-zinc-800/30 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if($artist->image)
                                <img src="{{ $artist->image }}" class="w-10 h-10 rounded-full object-cover">
                                @else
                                <div class="w-10 h-10 rounded-full bg-zinc-800 flex items-center justify-center flex-shrink-0"><x-icon name="user" size="18" class="text-zinc-600" /></div>
                                @endif
                                <div>
                                    <p class="text-sm font-medium">{{ $artist->name }}</p>
                                    <p class="text-xs text-zinc-500">{{ $artist->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-zinc-400">{{ $artist->tracks_count }}</td>
                        <td class="px-4 py-3 text-sm text-zinc-400">{{ number_format($artist->followers_count / 1000000, 1) }}M</td>
                        <td class="px-4 py-3">
                            @if($artist->verified)
                            <span class="bg-blue-500/10 text-blue-400 text-xs px-2 py-0.5 rounded-full">{{ __('Verified') }}</span>
                            @else
                            <span class="bg-zinc-800 text-zinc-500 text-xs px-2 py-0.5 rounded-full">No</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="/admin/artists/{{ $artist->slug }}/edit" class="text-xs text-zinc-400 hover:text-white px-2 py-1 rounded bg-zinc-800 hover:bg-zinc-700 transition-colors">{{ __('Edit') }}</a>
                                <form method="POST" action="/admin/artists/{{ $artist->slug }}" onsubmit="return confirm('{{ __('Delete this artist?') }}')">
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

    <div class="flex justify-center">
        {{ $artists->links() }}
    </div>
</div>
</x-admin-layout>
