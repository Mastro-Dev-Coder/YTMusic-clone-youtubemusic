<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Installation Complete') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-zinc-950 text-white antialiased min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md p-8 text-center">
        <div class="w-20 h-20 bg-green-500 rounded-3xl flex items-center justify-center mx-auto mb-6">
            <x-icon name="check-circle" size="40" class="text-white" />
        </div>
        <h1 class="text-3xl font-bold mb-2">{{ __('Installation Complete!') }}</h1>
        <p class="text-zinc-400 mb-8">{{ __(':name has been installed successfully. You can now start using your music platform.', ['name' => config('app.name')]) }}</p>

            <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-2xl p-6 mb-6 text-left">
                <h2 class="text-sm font-bold text-zinc-400 uppercase tracking-wider mb-3">{{ __('Admin Credentials') }}</h2>
                <div class="space-y-2">
                    <p class="text-sm"><span class="text-zinc-500">{{ __('Email:') }}</span> <span class="font-mono">{{ $admin_email }}</span></p>
                    <p class="text-sm"><span class="text-zinc-500">{{ __('Password:') }}</span> <span class="font-mono">{{ $admin_password }}</span></p>
                </div>
            </div>

        <div class="flex flex-col gap-3">
            <a href="/" class="bg-white text-black font-semibold py-3 rounded-full hover:bg-zinc-200 transition-colors">
                {{ __('Go to :name', ['name' => config('app.name')]) }}
            </a>
            <a href="/admin" class="bg-zinc-800 text-white font-medium py-3 rounded-full hover:bg-zinc-700 transition-colors">
                {{ __('Admin Dashboard') }}
            </a>
        </div>
    </div>
</body>
</html>
