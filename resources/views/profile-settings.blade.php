<x-layout title="{{ __('Settings') }} - {{ config('app.name') }}">
    @php
        $avatarUrl = $user->avatar ? asset('storage/' . $user->avatar) : null;
        $coverUrl = $user->cover ? asset('storage/' . $user->cover) : null;
        $initial = strtoupper(substr($user->name, 0, 1));
    @endphp

    @push('styles')
    <style>
        #main-header { background: transparent !important; backdrop-filter: none !important; -webkit-backdrop-filter: none !important; transition: background 0.3s ease, backdrop-filter 0.3s ease !important; }
        #main-header.header-solid { background: rgba(9,9,11,0.85) !important; backdrop-filter: blur(24px) !important; -webkit-backdrop-filter: blur(24px) !important; }
        .hover-reveal { opacity: 0; }
        .reveal-group:hover .hover-reveal { opacity: 1; }
    </style>
    @endpush

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function(){
        var h = document.getElementById('main-header');
        if(!h) return;
        function u(){ h.classList.toggle('header-solid', window.scrollY > 80); }
        window.addEventListener('scroll', u, {passive:true}); u();
    });
    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e){ document.getElementById(previewId).src = e.target.result; };
            reader.readAsDataURL(input.files[0]);
        }
    }
    </script>
    @endpush

    {{-- Hero --}}
    <div class="relative overflow-hidden -mt-16 pt-52 md:pt-56">
        <div class="absolute inset-0 bg-gradient-to-b from-zinc-800/20 via-zinc-950 to-zinc-950"></div>
        <div class="absolute inset-0 opacity-[0.07]" style="background: linear-gradient(135deg, #ef4444 0%, #a855f7 50%, #3b82f6 100%);"></div>
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-zinc-950 to-transparent"></div>
        <div class="relative px-4 md:px-6 lg:px-8 pb-10">
            <div class="flex items-end gap-5">
                <div class="w-16 h-16 md:w-20 md:h-20 rounded-full overflow-hidden ring-2 ring-white/10 shadow-2xl -mb-10 flex-shrink-0">
                    @if($avatarUrl)
                    <img src="{{ $avatarUrl }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-xl md:text-2xl font-bold text-white">{{ $initial }}</div>
                    @endif
                </div>
                <div class="min-w-0 pb-1">
                    <h1 class="text-xl md:text-2xl font-bold text-white">{{ __('Settings') }}</h1>
                    <p class="text-sm text-zinc-500 mt-0.5">{{ $user->name }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Body --}}
    <div class="px-4 md:px-6 lg:px-8 pb-16">
        <div class="max-w-3xl mx-auto mt-6 space-y-6">

            @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-2xl px-6 py-4 text-emerald-400 text-sm flex items-center gap-3 shadow-lg shadow-emerald-500/5">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="flex-shrink-0"><path d="M20 6L9 17l-5-5" stroke-linecap="round"/></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 rounded-2xl px-6 py-4 text-red-400 text-sm flex items-center gap-3 shadow-lg shadow-red-500/5">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="flex-shrink-0"><circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6M9 9l6 6" stroke-linecap="round"/></svg>
                <span class="font-medium">{{ $errors->first() }}</span>
            </div>
            @endif

            {{-- Cover --}}
            <div class="bg-zinc-900/40 backdrop-blur-sm border border-zinc-800/30 rounded-2xl overflow-hidden shadow-lg shadow-black/20">
                <div class="px-6 py-4 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-red-500/20 to-purple-500/20 flex items-center justify-center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-red-400"><rect x="3" y="3" width="18" height="18" rx="3" stroke="currentColor" stroke-width="1.5"/><circle cx="8.5" cy="8.5" r="1.5" stroke="currentColor" stroke-width="1.5" opacity="0.5"/><path d="M21 15l-5-5L5 21" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-white">{{ __('Cover') }}</h2>
                        <p class="text-[11px] text-zinc-500 mt-0.5">{{ __('Profile background image') }}</p>
                    </div>
                </div>
                <div class="px-6 pb-6">
                    <form method="POST" action="{{ route('profile.cover.upload') }}" enctype="multipart/form-data" id="coverForm">
                        @csrf
                        <div class="reveal-group relative w-full aspect-[3/1] rounded-xl overflow-hidden bg-zinc-800/60 cursor-pointer shadow-inner shadow-black/20" onclick="document.getElementById('coverInput').click()">
                            @if($coverUrl)
                            <img src="{{ $coverUrl }}" id="coverPrev" class="w-full h-full object-cover transition-all duration-700 hover:scale-105">
                            @else
                            <div id="coverPrev" class="w-full h-full flex flex-col items-center justify-center gap-2.5">
                                <div class="w-12 h-12 rounded-full bg-zinc-800 border border-zinc-700/40 flex items-center justify-center">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="text-zinc-500"><rect x="3" y="3" width="18" height="18" rx="3" stroke="currentColor" stroke-width="1.5"/><circle cx="8.5" cy="8.5" r="1.5" stroke="currentColor" stroke-width="1.5" opacity="0.5"/><path d="M21 15l-5-5L5 21" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                                </div>
                                <span class="text-sm text-zinc-500 font-medium">{{ __('Click to upload') }}</span>
                                <span class="text-[11px] text-zinc-600">{{ __('JPG, PNG, WebP. Max 5MB.') }}</span>
                            </div>
                            @endif
                            <div class="hover-reveal absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent transition-opacity duration-300 flex items-center justify-center">
                                <span class="text-sm font-medium text-white bg-white/10 backdrop-blur-md border border-white/10 rounded-full px-5 py-2 shadow-lg">{{ __('Choose image') }}</span>
                            </div>
                            <input id="coverInput" type="file" name="cover" accept="image/*" onchange="previewImage(this, 'coverPrev'); document.getElementById('coverForm').submit()" class="hidden">
                        </div>
                    </form>
                    @if($coverUrl)
                    <div class="mt-3 flex justify-end">
                        <form method="POST" action="{{ route('profile.cover.remove') }}">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('{{ __('Remove cover?') }}')" class="text-xs text-zinc-500 hover:text-red-400 transition-colors flex items-center gap-1.5">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" stroke-linecap="round"/></svg>
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Avatar --}}
            <div class="bg-zinc-900/40 backdrop-blur-sm border border-zinc-800/30 rounded-2xl overflow-hidden shadow-lg shadow-black/20">
                <div class="px-6 py-4 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-sky-500/20 to-indigo-500/20 flex items-center justify-center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-sky-400"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5" opacity="0.5"/><path d="M5 21v-1a7 7 0 0 1 7-7v0a7 7 0 0 1 7 7v1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-white">{{ __('Avatar') }}</h2>
                        <p class="text-[11px] text-zinc-500 mt-0.5">{{ __('Your profile image') }}</p>
                    </div>
                </div>
                <div class="px-6 pb-6 flex items-center gap-6">
                    <form method="POST" action="{{ route('profile.avatar.upload') }}" enctype="multipart/form-data" id="avatarForm">
                        @csrf
                        <div class="reveal-group relative w-24 h-24 rounded-full overflow-hidden bg-zinc-800 ring-2 ring-zinc-700/30 cursor-pointer flex-shrink-0 shadow-xl shadow-black/30" onclick="document.getElementById('avatarInput').click()">
                            @if($avatarUrl)
                            <img src="{{ $avatarUrl }}" id="avatarPrev" class="w-full h-full object-cover transition-all duration-500">
                            @else
                            <div id="avatarPrev" class="w-full h-full flex items-center justify-center text-3xl font-bold text-zinc-500">{{ $initial }}</div>
                            @endif
                            <div class="hover-reveal absolute inset-0 bg-black/60 rounded-full transition-opacity duration-300 flex items-center justify-center">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="text-white"><path d="M17 3a2.85 2.85 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                            <input id="avatarInput" type="file" name="avatar" accept="image/*" onchange="previewImage(this, 'avatarPrev'); document.getElementById('avatarForm').submit()" class="hidden">
                        </div>
                    </form>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-white">{{ $user->name }}</p>
                        <p class="text-xs text-zinc-500 mt-1">{{ __('JPG, PNG, WebP. Max 2MB.') }}</p>
                        <div class="flex items-center gap-3 mt-2.5">
                            <span class="text-[11px] text-zinc-600">{{ __('1:1 recommended') }}</span>
                            @if($avatarUrl)
                            <form method="POST" action="{{ route('profile.avatar.remove') }}">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('{{ __('Remove avatar?') }}')" class="text-[11px] text-zinc-500 hover:text-red-400 transition-colors">{{ __('Remove') }}</button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Account --}}
            <div class="bg-zinc-900/40 backdrop-blur-sm border border-zinc-800/30 rounded-2xl overflow-hidden shadow-lg shadow-black/20">
                <div class="px-6 py-4 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-500/20 to-teal-500/20 flex items-center justify-center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-emerald-400"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><path d="M12 6v6l4 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-white">{{ __('Account') }}</h2>
                        <p class="text-[11px] text-zinc-500 mt-0.5">{{ __('Personal info and security') }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PUT')
                    <div class="px-6 pb-6 space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-medium text-zinc-400 mb-1.5">{{ __('Name') }}</label>
                                <div class="relative">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-600"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5" opacity="0.5"/><path d="M5 21v-1a7 7 0 0 1 7-7v0a7 7 0 0 1 7 7v1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                        class="w-full bg-zinc-800/40 border border-zinc-700/30 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500/30 transition-all">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-zinc-400 mb-1.5">{{ __('Username') }}</label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-600 text-sm font-medium">@</span>
                                    <input type="text" name="username" value="{{ old('username', $user->username) }}" placeholder="{{ __('username') }}"
                                        class="w-full bg-zinc-800/40 border border-zinc-700/30 rounded-xl pl-9 pr-4 py-2.5 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500/30 transition-all">
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-400 mb-1.5">{{ __('Email') }}</label>
                            <div class="relative">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-600"><path d="M22 6L12 13 2 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M2 6v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                    class="w-full bg-zinc-800/40 border border-zinc-700/30 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500/30 transition-all">
                            </div>
                        </div>

                        <div class="border-t border-zinc-800/30 pt-5">
                            <div class="flex items-center gap-2 mb-4">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="text-zinc-500"><rect x="3" y="11" width="18" height="11" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M7 11V7a5 5 0 0 1 10 0v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                <span class="text-xs font-medium text-zinc-400">{{ __('Change password') }} <span class="text-zinc-600 font-normal">{{ __('(optional)') }}</span></span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs text-zinc-500 mb-1.5">{{ __('Current') }}</label>
                                    <input type="password" name="current_password" placeholder="••••••••"
                                        class="w-full bg-zinc-800/40 border border-zinc-700/30 rounded-xl px-4 py-2.5 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500/30 transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs text-zinc-500 mb-1.5">{{ __('New') }}</label>
                                    <input type="password" name="new_password" placeholder="{{ __('Min. 8 characters') }}"
                                        class="w-full bg-zinc-800/40 border border-zinc-700/30 rounded-xl px-4 py-2.5 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500/30 transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs text-zinc-500 mb-1.5">{{ __('Confirm') }}</label>
                                    <input type="password" name="new_password_confirmation" placeholder="••••••••"
                                        class="w-full bg-zinc-800/40 border border-zinc-700/30 rounded-xl px-4 py-2.5 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500/30 transition-all">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-zinc-800/20 border-t border-zinc-800/30 flex items-center justify-between">
                        <a href="{{ route('profile.show') }}" class="inline-flex items-center gap-1.5 text-xs text-zinc-500 hover:text-white transition-colors group">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="group-hover:-translate-x-0.5 transition-transform"><path d="M19 12H5m7-7-7 7 7 7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ __('Back to profile') }}
                        </a>
                        <button type="submit" class="inline-flex items-center gap-2 text-sm font-semibold bg-white text-black rounded-full px-6 py-2.5 hover:bg-zinc-200 active:scale-[0.97] transition-all shadow-lg shadow-black/30">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round"/></svg>
                            {{ __('Save') }}
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-layout>