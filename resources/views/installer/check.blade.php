<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('System Check - Installer') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-zinc-950 text-white antialiased min-h-screen flex items-center justify-center">
    <div class="w-full max-w-lg p-8">
        <div class="text-center mb-8">
            <div class="w-14 h-14 bg-red-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <x-icon name="settings" size="28" class="text-white" />
            </div>
            <h1 class="text-2xl font-bold">{{ __('System Requirements') }}</h1>
            <p class="text-zinc-400 text-sm mt-1">{{ __('Checking server compatibility') }}</p>
        </div>

        <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-2xl p-6">
            <div class="space-y-3 mb-6">
                @foreach($checks as $check)
                <div class="flex items-center gap-3 p-3 rounded-xl {{ $check['passed'] ? 'bg-green-500/10 border border-green-500/20' : 'bg-red-500/10 border border-red-500/20' }}">
                    @if($check['passed'])
                    <x-icon name="check-circle" size="20" class="text-green-400 flex-shrink-0" />
                    @else
                    <x-icon name="close-circle" size="20" class="text-red-400 flex-shrink-0" />
                    @endif
                    <div class="flex-1">
                        <p class="text-sm font-medium">{{ $check['label'] }}</p>
                        <p class="text-xs text-zinc-500">{{ __('Required:') }} {{ $check['required'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            @if(collect($checks)->every('passed'))
            <a href="/installer/configure" class="block w-full bg-white text-black font-semibold py-3 rounded-full text-center hover:bg-zinc-200 transition-colors">
                {{ __('Continue') }}
            </a>
            @else
            <div class="text-center">
                <p class="text-red-400 text-sm mb-3">{{ __('Some requirements are not met. Please fix them and try again.') }}</p>
                <a href="/installer/check" class="inline-flex items-center gap-2 bg-zinc-800 text-white font-medium px-6 py-2.5 rounded-full hover:bg-zinc-700 transition-colors">
                    {{ __('Retry Check') }}
                </a>
            </div>
            @endif
        </div>
    </div>
</body>
</html>
