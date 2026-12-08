<x-admin-layout title="SEO Settings - Admin" header-title="SEO Settings" header-subtitle="{{ __('Meta tags and search engine preferences') }}">

<x-slot name="headerActions">
<a href="/admin/settings/general" class="flex items-center gap-2 text-sm text-zinc-400 hover:text-white transition-colors">
    <x-icon name="alt-arrow-left" size="14" />
    {{ __('General') }}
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
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Meta Description') }}</label>
            <textarea name="app_description" rows="3" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50 resize-none">{{ $app_description }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Meta Keywords') }}</label>
            <input type="text" name="seo_keywords" value="{{ $seo_keywords }}" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Author') }}</label>
                <input type="text" name="seo_author" value="{{ $seo_author }}" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Robots Meta') }}</label>
                <input type="text" name="seo_robots" value="{{ $seo_robots }}" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Google Analytics ID') }}</label>
            <input type="text" name="google_analytics_id" value="{{ $google_analytics_id }}" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50" placeholder="{{ __('G-XXXXXXXXXX') }}">
        </div>
        <div class="flex justify-end pt-4 border-t border-zinc-800/50">
            <button type="submit" class="bg-white text-black font-semibold px-6 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors">{{ __('Save Settings') }}</button>
        </div>
    </form>
</div>
</x-admin-layout>
