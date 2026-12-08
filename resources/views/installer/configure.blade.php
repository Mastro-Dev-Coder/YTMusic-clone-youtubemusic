<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Configuration') }} - {{ __('Installer') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-zinc-950 text-white antialiased min-h-screen flex items-center justify-center">
    <div class="w-full max-w-lg p-8">
        <div class="text-center mb-8">
            <div class="w-14 h-14 bg-red-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <x-icon name="settings" size="28" class="text-white" />
            </div>
            <h1 class="text-2xl font-bold">{{ __('Configuration') }}</h1>
            <p class="text-zinc-400 text-sm mt-1">{{ __('Set up your application') }}</p>
        </div>

        <form method="POST" action="/installer/install" class="space-y-6">
            @csrf

            <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-2xl p-6 space-y-4">
                <h2 class="text-sm font-bold text-zinc-400 uppercase tracking-wider">{{ __('Application') }}</h2>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('App Name') }}</label>
                    <input type="text" name="app_name" value="{{ config('app.name', 'YT Music') }}" required
                           class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                </div>
            </div>

            <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-2xl p-6 space-y-4">
                <h2 class="text-sm font-bold text-zinc-400 uppercase tracking-wider">{{ __('Admin Account') }}</h2>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Name') }}</label>
                    <input type="text" name="admin_name" value="Admin" required class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Email') }}</label>
                    <input type="email" name="admin_email" value="admin@ytmusic.app" required class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Password') }}</label>
                    <input type="password" name="admin_password" required minlength="8" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Confirm Password') }}</label>
                    <input type="password" name="admin_password_confirmation" required class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                </div>
            </div>

            <button type="submit" class="w-full bg-white text-black font-semibold py-3 rounded-full hover:bg-zinc-200 transition-colors">
                {{ __('Install YT Music') }}
            </button>
        </form>
    </div>
</body>
</html>
