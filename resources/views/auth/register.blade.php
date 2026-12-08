<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Register') }} - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-zinc-950 text-white antialiased min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md p-8">
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-2 mb-4">
                @if(config('app.logo'))
                <div class="w-10 h-10 rounded-xl flex items-center justify-center overflow-hidden">
                    <img src="/storage/{{ config('app.logo') }}" class="w-full h-full object-contain" alt="{{ config('app.name') }}">
                </div>
                @else
                <div class="w-10 h-10 bg-red-500 rounded-xl flex items-center justify-center">
                    <x-icon name="music-note" size="24" class="text-white" />
                </div>
                @endif
                <span class="text-xl font-bold">{{ config('app.name') }}</span>
            </a>
            <h1 class="text-2xl font-bold">{{ __('Create account') }}</h1>
            <p class="text-zinc-400 text-sm mt-1">{{ __('Start your music journey') }}</p>
        </div>

        @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4 mb-6">
            @foreach($errors->all() as $error)
            <p class="text-red-400 text-sm">{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form method="POST" action="/register" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Name') }}</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-3 text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-red-500/50 focus:border-transparent transition-all"
                       placeholder="{{ __('Your name') }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-3 text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-red-500/50 focus:border-transparent transition-all"
                       placeholder="{{ __('you@example.com') }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Password') }}</label>
                <input type="password" name="password" required
                       class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-3 text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-red-500/50 focus:border-transparent transition-all"
                       placeholder="••••••••">
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Confirm Password') }}</label>
                <input type="password" name="password_confirmation" required
                       class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-3 text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-red-500/50 focus:border-transparent transition-all"
                       placeholder="••••••••">
            </div>
            <button type="submit" class="w-full bg-white text-black font-semibold py-3 rounded-full hover:bg-zinc-200 transition-colors">
                {{ __('Create Account') }}
            </button>
        </form>

        <p class="text-center text-sm text-zinc-500 mt-6">
            {{ __('Already have an account?') }}
            <a href="/login" class="text-white hover:underline">{{ __('Sign in') }}</a>
        </p>
    </div>
</body>
</html>
