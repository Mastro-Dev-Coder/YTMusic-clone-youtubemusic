<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-zinc-950 text-white antialiased min-h-screen flex flex-col">
    {{-- Hero --}}
    <div class="flex-1 flex items-center justify-center p-8">
        <div class="text-center max-w-2xl">
            <div
                class="w-20 h-20 bg-red-500 rounded-3xl flex items-center justify-center mx-auto mb-8 animate-pulse-glow">
                <x-icon name="music-note" size="40" class="text-white" />
            </div>
            <h1 class="text-5xl md:text-7xl font-bold mb-4">
                <span class="gradient-text">{{ config('app.name') }}</span>
            </h1>
            <p class="text-zinc-400 text-lg mb-8">{{ config('app.tagline', 'Your music, your way') }}</p>
            <div class="flex items-center justify-center gap-4">
                @auth
                    <a href="/"
                        class="bg-white text-black font-semibold px-8 py-3 rounded-full hover:bg-zinc-200 transition-colors">
                        {{ __('Open Player') }}
                    </a>
                    @if (auth()->user()->isAdmin())
                        <a href="/admin"
                            class="border border-zinc-700 hover:border-zinc-500 text-zinc-300 font-medium px-8 py-3 rounded-full transition-colors">
                            {{ __('Admin Panel') }}
                        </a>
                    @endif
                @else
                    <a href="/login"
                        class="bg-white text-black font-semibold px-8 py-3 rounded-full hover:bg-zinc-200 transition-colors">
                        {{ __('Get Started') }}
                    </a>
                    <a href="/browse"
                        class="border border-zinc-700 hover:border-zinc-500 text-zinc-300 font-medium px-8 py-3 rounded-full transition-colors">
                        {{ __('Browse Music') }}
                    </a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="border-t border-zinc-800/50 p-6 text-center">
        <p class="text-xs text-zinc-600">{{ config('app.name') }} &copy; {{ date('Y') }} &middot; {{ __('Built with Laravel') }}
        </p>
    </footer>
</body>

</html>
