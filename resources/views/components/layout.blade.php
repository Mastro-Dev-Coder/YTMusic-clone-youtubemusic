@props([
    'title' => config('app.name'),
    'description' => config('app.description'),
    'keywords' => config('app.keywords'),
    'ogType' => 'website',
    'ogImage' => null,
    'bodyAttr' => '',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="keywords" content="{{ $keywords }}">
    <meta name="author" content="{{ config('app.seo_author') }}">
    <meta name="robots" content="{{ config('app.robots') }}">
    <link rel="canonical" href="{{ url()->current() }}">

    @if (config('app.favicon'))
        <link rel="icon" type="image/png" sizes="32x32" href="/storage/{{ config('app.favicon') }}">
        <link rel="apple-touch-icon" href="/storage/{{ config('app.favicon') }}">
    @else
        <link rel="icon" type="image/svg+xml"
            href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ef4444'><path d='M9 18V5l12-2v13'/><circle cx='6' cy='18' r='3'/><circle cx='18' cy='16' r='3'/></svg>">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}">
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
    @elseif(config('app.logo'))
        <meta property="og:image" content="{{ url('/storage/' . config('app.logo')) }}">
    @endif

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    @if ($ogImage)
        <meta name="twitter:image" content="{{ $ogImage }}">
    @elseif(config('app.logo'))
        <meta name="twitter:image" content="{{ url('/storage/' . config('app.logo')) }}">
    @endif

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "MusicPlatform",
        "name": "{{ config('app.name') }}",
        "url": "{{ url('/') }}",
        "description": "{{ config('app.description') }}",
        @if(config('app.logo'))"logo": "{{ url('/storage/' . config('app.logo')) }}",@endif
        "sameAs": []
    }
    </script>

    @stack('styles')

    @if (config('app.analytics_id'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('app.analytics_id') }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', '{{ config('app.analytics_id') }}');
        </script>
    @endif
</head>

<body class="bg-zinc-950 text-white antialiased min-h-screen flex flex-col overflow-x-hidden"
    @if ($bodyAttr) {{ $bodyAttr }} @endif
    data-page="{{ request()->routeIs('home') ? 'home' : 'other' }}"
    data-sidebar-open="true">

    @if (config('app.maintenance_mode') === 'true')
        @auth
            @if (auth()->user()->isAdmin())
                <div class="bg-yellow-500/10 border-b border-yellow-500/30 px-4 py-2 text-center text-sm text-yellow-400">
                    {{ __('Maintenance mode is active — only admins can see the site') }}
                </div>
            @else
                <div class="flex items-center justify-center min-h-screen flex-col gap-4 px-4">
                    <div class="w-16 h-16 bg-zinc-800 rounded-full flex items-center justify-center">
                        <x-icon name="settings" size="28" class="text-zinc-500" />
                    </div>
                    <h1 class="text-xl font-bold text-white">{{ __('Under Maintenance') }}</h1>
                    <p class="text-zinc-400 text-sm text-center max-w-md">{{ __('We are currently performing some maintenance. Please check back shortly.') }}</p>
                </div>
                @php return; @endphp
            @endif
        @else
            <div class="flex items-center justify-center min-h-screen flex-col gap-4 px-4">
                <div class="w-16 h-16 bg-zinc-800 rounded-full flex items-center justify-center">
                    <x-icon name="settings" size="28" class="text-zinc-500" />
                </div>
                <h1 class="text-xl font-bold text-white">{{ __('Under Maintenance') }}</h1>
                <p class="text-zinc-400 text-sm text-center max-w-md">{{ __('We are currently performing some maintenance. Please check back shortly.') }}</p>
            </div>
            @php return; @endphp
        @endauth
    @endif

    <x-sidebar />

    <div id="main-wrapper" class="flex flex-1 min-w-0">
        <main id="content" class="flex-1 min-w-0 pb-28 relative">
            <x-header />
            {{ $slot }}
            @stack('styles')
            @stack('scripts')
        </main>
    </div>

    <x-player />
</body>

</html>
