<x-admin-layout title="Features Settings - Admin" header-title="{{ __('Features') }}" header-subtitle="{{ __('Enable or disable site features, security, and display options') }}">

<x-slot name="headerActions">
<a href="/admin/settings/general" class="flex items-center gap-2 text-sm text-zinc-400 hover:text-white transition-colors">
    {{ __('General Settings') }}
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

    <form method="POST" action="/admin/settings" class="space-y-8">
        @csrf

        {{-- Feature Toggles --}}
        <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6 space-y-5">
            <h3 class="text-sm font-semibold text-white uppercase tracking-wider">{{ __('Feature Toggles') }}</h3>
            <div class="space-y-4">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="enable_podcast" value="false">
                    <input type="checkbox" name="enable_podcast" value="true" {{ $enable_podcast === 'true' ? 'checked' : '' }} class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
                    <div>
                        <span class="text-sm font-medium text-zinc-300">{{ __('Podcast') }}</span>
                        <p class="text-xs text-zinc-500">{{ __('Show or hide the Podcast section in the sidebar') }}</p>
                    </div>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="enable_radio" value="false">
                    <input type="checkbox" name="enable_radio" value="true" {{ $enable_radio === 'true' ? 'checked' : '' }} class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
                    <div>
                        <span class="text-sm font-medium text-zinc-300">{{ __('Radio') }}</span>
                        <p class="text-xs text-zinc-500">{{ __('Show or hide the Radio section in the sidebar') }}</p>
                    </div>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="enable_friends_room" value="false">
                    <input type="checkbox" name="enable_friends_room" value="true" {{ $enable_friends_room === 'true' ? 'checked' : '' }} class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
                    <div>
                        <span class="text-sm font-medium text-zinc-300">{{ __("Friend's Room") }}</span>
                        <p class="text-xs text-zinc-500">{{ __('Show or hide the Friend\'s Room section in the sidebar') }}</p>
                    </div>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="enable_likes" value="false">
                    <input type="checkbox" name="enable_likes" value="true" {{ $enable_likes === 'true' ? 'checked' : '' }} class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
                    <div>
                        <span class="text-sm font-medium text-zinc-300">{{ __('Likes') }}</span>
                        <p class="text-xs text-zinc-500">{{ __('Enable or disable the likes / heart feature') }}</p>
                    </div>
                </label>
            </div>
        </div>

        {{-- Display & Pagination --}}
        <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6 space-y-5">
            <h3 class="text-sm font-semibold text-white uppercase tracking-wider">{{ __('Display') }}</h3>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Items Per Page') }}</label>
                <select name="items_per_page" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                    <option value="12" {{ $items_per_page === '12' ? 'selected' : '' }}>12</option>
                    <option value="24" {{ $items_per_page === '24' ? 'selected' : '' }}>24</option>
                    <option value="48" {{ $items_per_page === '48' ? 'selected' : '' }}>48</option>
                    <option value="96" {{ $items_per_page === '96' ? 'selected' : '' }}>96</option>
                </select>
                <p class="text-xs text-zinc-500 mt-1">{{ __('Number of items to display per page in listings') }}</p>
            </div>
        </div>

        {{-- Security --}}
        <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6 space-y-5">
            <h3 class="text-sm font-semibold text-white uppercase tracking-wider">{{ __('Security') }}</h3>
            <div class="space-y-4">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="maintenance_mode" value="false">
                    <input type="checkbox" name="maintenance_mode" value="true" {{ $maintenance_mode === 'true' ? 'checked' : '' }} class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
                    <div>
                        <span class="text-sm font-medium text-zinc-300">{{ __('Maintenance Mode') }}</span>
                        <p class="text-xs text-zinc-500">{{ __('Put the site in maintenance mode (visible only to admins)') }}</p>
                    </div>
                </label>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Session Lifetime') }}</label>
                    <select name="session_lifetime" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                        <option value="60" {{ $session_lifetime === '60' ? 'selected' : '' }}>{{ __('60 minutes') }}</option>
                        <option value="120" {{ $session_lifetime === '120' ? 'selected' : '' }}>{{ __('120 minutes') }}</option>
                        <option value="180" {{ $session_lifetime === '180' ? 'selected' : '' }}>{{ __('180 minutes') }}</option>
                        <option value="240" {{ $session_lifetime === '240' ? 'selected' : '' }}>{{ __('240 minutes') }}</option>
                        <option value="480" {{ $session_lifetime === '480' ? 'selected' : '' }}>{{ __('480 minutes') }}</option>
                        <option value="1440" {{ $session_lifetime === '1440' ? 'selected' : '' }}>{{ __('1440 minutes (24 hours)') }}</option>
                    </select>
                    <p class="text-xs text-zinc-500 mt-1">{{ __('How long before a user session expires') }}</p>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-white text-black font-semibold px-6 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors">{{ __('Save Settings') }}</button>
        </div>
    </form>
</div>
</x-admin-layout>