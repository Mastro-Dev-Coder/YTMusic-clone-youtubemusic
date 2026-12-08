<x-admin-layout title="Manage Albums - Admin" header-title="Albums" :header-subtitle="$albums->total() . ' ' . __('total albums')">

<x-slot name="headerActions">
<a href="/admin/albums/create" class="flex items-center gap-2 bg-white text-black font-semibold px-4 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors">
    <x-icon name="add-circle" size="16" />
    {{ __('Add Album') }}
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
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Album') }}</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Artist') }}</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Genre') }}</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Tracks') }}</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Year') }}</th>
                        <th class="text-right px-4 py-3 text-xs font-medium text-zinc-400">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($albums as $album)
                    <tr class="border-b border-zinc-800/20 hover:bg-zinc-800/30 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if($album->cover)
                                <img src="{{ $album->cover }}" class="w-10 h-10 rounded-lg object-cover">
                                @else
                                <div class="w-10 h-10 rounded-lg bg-zinc-800 flex items-center justify-center flex-shrink-0"><x-icon name="disc" size="18" class="text-zinc-600" /></div>
                                @endif
                                <div>
                                    <p class="text-sm font-medium">{{ $album->title }}</p>
                                    <p class="text-xs text-zinc-500">{{ $album->type }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-zinc-400">{{ $album->artist->name }}</td>
                        <td class="px-4 py-3 text-sm text-zinc-400">{{ $album->genre?->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-zinc-400">{{ $album->tracks_count }}</td>
                        <td class="px-4 py-3 text-sm text-zinc-400">{{ $album->year }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="/admin/albums/{{ $album->slug }}/edit" class="text-xs text-zinc-400 hover:text-white px-2 py-1 rounded bg-zinc-800 hover:bg-zinc-700 transition-colors">{{ __('Edit') }}</a>
                                <form method="POST" action="/admin/albums/{{ $album->slug }}" onsubmit="return confirm('{{ __('Delete this album?') }}')">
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

    <div class="flex justify-center">{{ $albums->links() }}</div>
</div>
</x-admin-layout>
