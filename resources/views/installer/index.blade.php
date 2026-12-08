<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Installer') }} - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-zinc-950 text-white antialiased min-h-screen flex items-center justify-center">
    <div class="w-full max-w-lg p-8">
        <div class="text-center mb-8">
            @if(config('app.logo'))
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-4 overflow-hidden">
                <img src="/storage/{{ config('app.logo') }}" class="w-full h-full object-contain" alt="{{ config('app.name') }}">
            </div>
            @else
            <div class="w-14 h-14 bg-red-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <x-icon name="music-note" size="28" class="text-white" />
            </div>
            @endif
            <h1 class="text-2xl font-bold">{{ config('app.name') }} {{ __('Installer') }}</h1>
            <p class="text-zinc-400 text-sm mt-1">{{ __('Set up your music platform') }}</p>
        </div>

        <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-2xl p-6">
            <div class="space-y-4 mb-6">
                <div class="flex items-center gap-3 text-zinc-400">
                    <div class="w-8 h-8 bg-red-500/20 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-xs font-bold text-red-400">1</span>
                    </div>
                    <span class="text-sm">{{ __('System Requirements') }}</span>
                    <span class="text-xs text-green-400 ml-auto flex items-center gap-1">
                        <x-icon name="check-circle" size="14" />
                        {{ __('Check') }}
                    </span>
                </div>
                <div class="flex items-center gap-3 text-white">
                    <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-xs font-bold text-white">2</span>
                    </div>
                    <span class="text-sm font-medium">{{ __('Configuration') }}</span>
                </div>
                <div class="flex items-center gap-3 text-zinc-600">
                    <div class="w-8 h-8 bg-zinc-800 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-xs font-bold">3</span>
                    </div>
                    <span class="text-sm">{{ __('Installation') }}</span>
                </div>
            </div>

            <div class="text-center py-6">
                <p class="text-zinc-400 text-sm mb-4">{{ __('Ready to set up your :name instance?', ['name' => config('app.name')]) }}</p>
                <a href="/installer/check" class="inline-flex items-center gap-2 bg-white text-black font-semibold px-6 py-2.5 rounded-full hover:bg-zinc-200 transition-colors">
                    {{ __('Begin Installation') }}
                    <x-icon name="alt-arrow-right" size="16" />
                </a>
            </div>
        </div>
    </div>
</body>
</html>
