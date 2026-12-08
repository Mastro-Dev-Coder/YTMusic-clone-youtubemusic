<x-admin-layout title="Branding - Admin" header-title="Branding" header-subtitle="{{ __('Logo and favicon') }}">

<x-slot name="headerActions">
<a href="/admin/settings/general" class="flex items-center gap-2 text-sm text-zinc-400 hover:text-white transition-colors">
    <x-icon name="alt-arrow-left" size="14" />
    {{ __('General') }}
</a>
</x-slot>
<div class="p-4 md:p-6 lg:p-8 max-w-2xl space-y-8">
    @if(session('success'))
    <div class="bg-green-500/10 border border-green-500/30 rounded-xl p-4 text-green-400 text-sm flex items-center gap-2">
        <x-icon name="check-circle" size="18" />
        {{ session('success') }}
    </div>
    @endif

    {{-- Logo --}}
    <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6">
        <h2 class="text-base font-semibold text-white mb-4">{{ __('Site Logo') }}</h2>
        <div class="flex items-start gap-6">
            <div class="w-24 h-24 rounded-xl bg-zinc-800 border border-zinc-700/50 flex items-center justify-center flex-shrink-0 overflow-hidden">
                @if($app_logo)
                <img src="/storage/{{ $app_logo }}" class="w-full h-full object-contain">
                @else
                <x-icon name="music-note" size="36" class="text-zinc-600" />
                @endif
            </div>
            <div class="flex-1 space-y-3">
                <form method="POST" action="/admin/settings/branding/logo" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <input type="file" name="logo" accept="image/*" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-500/20 file:text-red-400 hover:file:bg-red-500/30 file:cursor-pointer">
                    <div class="flex gap-2">
                        <button type="submit" class="bg-white text-black font-semibold px-5 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors">{{ __('Upload') }}</button>
                        @if($app_logo)
                        <a href="/admin/settings/branding/logo/remove" class="px-4 py-2 text-sm font-medium text-red-400 hover:text-red-300 transition-colors" onclick="return confirm('{{ __('Remove logo?') }}')">{{ __('Remove') }}</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Favicon --}}
    <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6">
        <h2 class="text-base font-semibold text-white mb-4">{{ __('Favicon') }}</h2>
        <div class="flex items-start gap-6">
            <div class="w-12 h-12 rounded-xl bg-zinc-800 border border-zinc-700/50 flex items-center justify-center flex-shrink-0 overflow-hidden">
                @if($app_favicon)
                <img src="/storage/{{ $app_favicon }}" class="w-full h-full object-contain">
                @else
                <x-icon name="music-note" size="20" class="text-zinc-600" />
                @endif
            </div>
            <div class="flex-1 space-y-3">
                <form method="POST" action="/admin/settings/branding/favicon" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <input type="file" name="favicon" accept="image/*" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-500/20 file:text-red-400 hover:file:bg-red-500/30 file:cursor-pointer">
                    <div class="flex gap-2">
                        <button type="submit" class="bg-white text-black font-semibold px-5 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors">{{ __('Upload') }}</button>
                        @if($app_favicon)
                        <a href="/admin/settings/branding/favicon/remove" class="px-4 py-2 text-sm font-medium text-red-400 hover:text-red-300 transition-colors" onclick="return confirm('{{ __('Remove favicon?') }}')">{{ __('Remove') }}</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</x-admin-layout>
