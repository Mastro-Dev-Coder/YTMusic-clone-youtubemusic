<x-admin-layout title="General Settings - Admin" header-title="General Settings" header-subtitle="{{ __('Site name, tagline, and registration') }}">

<x-slot name="headerActions">
<a href="/admin/settings/seo" class="flex items-center gap-2 text-sm text-zinc-400 hover:text-white transition-colors">
    {{ __('SEO Settings') }}
    <x-icon name="alt-arrow-right" size="14" />
</a>
</x-slot>
<div class="p-4 md:p-6 lg:p-8 max-w-2xl">
    @if(session('success'))
    <div class="mb-6 bg-green-500/10 border border-green-500/30 rounded-xl p-4 text-green-400 text-sm flex items-center gap-2">
        <x-icon name="check-circle" size="18" />
        {{ session('success') }}
    </div>
    @endif

    <form method="POST" action="/admin/settings" class="space-y-6 bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6">
        @csrf
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Site Name *') }}</label>
            <input type="text" name="app_name" value="{{ $app_name }}" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
        </div>
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Tagline') }}</label>
            <input type="text" name="app_tagline" value="{{ $app_tagline }}" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
        </div>
        <div>
            <label class="flex items-center gap-3">
                <input type="hidden" name="allow_registration" value="false">
                <input type="checkbox" name="allow_registration" value="true" {{ $allow_registration === 'true' ? 'checked' : '' }} class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
                <span class="text-sm font-medium text-zinc-400">{{ __('Allow user registration') }}</span>
            </label>
        </div>
        <div class="flex justify-end pt-4 border-t border-zinc-800/50">
            <button type="submit" class="bg-white text-black font-semibold px-6 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors">{{ __('Save Settings') }}</button>
        </div>
    </form>
</div>
</x-admin-layout>
