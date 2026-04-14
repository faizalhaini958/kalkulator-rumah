<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('app.site_title') }}</title>
    <meta name="description" content="{{ $metaDescription ?? __('app.site_description') }}">
    <meta name="keywords" content="kos bina rumah, kalkulator pembinaan, kontraktor pantai timur, harga bahan binaan, builder cost calculator">

    {{-- Open Graph --}}
    <meta property="og:title" content="{{ $title ?? __('app.site_title') }}">
    <meta property="og:description" content="{{ $metaDescription ?? __('app.site_description') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ app()->getLocale() === 'ms' ? 'ms_MY' : 'en_MY' }}">

    {{-- Structured Data --}}
    @php
    $jsonLd = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'WebApplication',
        'name' => 'Builder Cost Calculator',
        'description' => __('app.site_description'),
        'url' => url('/'),
        'applicationCategory' => 'FinanceApplication',
        'operatingSystem' => 'Web',
        'inLanguage' => ['ms', 'en'],
        'areaServed' => [
            '@type' => 'Place',
            'name' => 'Pantai Timur, Malaysia',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    @endphp
    <script type="application/ld+json">{!! $jsonLd !!}</script>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{-- Leaflet Maps (CDN) --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    @stack('head')
</head>
<body class="min-h-screen bg-background text-foreground antialiased" x-data="{ mobileMenu: false }">
    {{-- Header --}}
    <header class="sticky top-0 z-50 w-full border-b border-border bg-background/95 backdrop-blur supports-backdrop-filter:bg-background/60">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 transition-opacity hover:opacity-80">
                <div class="flex size-9 items-center justify-center rounded-lg bg-primary shadow-sm">
                    <svg class="size-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="text-base font-bold tracking-tight">BuildCost</span>
                    <span class="hidden text-[10px] font-medium text-muted-foreground sm:block">Pantai Timur</span>
                </div>
            </a>

            {{-- Desktop Nav --}}
            <nav class="hidden items-center gap-1 md:flex">
                <a href="{{ route('home') }}" class="btn-ghost btn-sm rounded-lg {{ request()->routeIs('home') ? 'bg-accent text-accent-foreground' : 'text-muted-foreground' }}">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008Zm0 2.25h.008v.008H8.25V13.5Zm0 2.25h.008v.008H8.25v-.008Zm0 2.25h.008v.008H8.25V18Zm2.498-6.75h.007v.008h-.007v-.008Zm0 2.25h.007v.008h-.007V13.5Zm0 2.25h.007v.008h-.007v-.008Zm0 2.25h.007v.008h-.007V18Zm2.504-6.75h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V13.5Zm0 2.25h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V18Zm2.498-6.75h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V13.5ZM8.25 6h7.5v2.25h-7.5V6ZM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.65 4.5 4.757V19.5a2.25 2.25 0 0 0 2.25 2.25h10.5a2.25 2.25 0 0 0 2.25-2.25V4.757c0-1.108-.806-2.057-1.907-2.185A48.507 48.507 0 0 0 12 2.25Z" /></svg>
                    {{ __('estimate.title') }}
                </a>
                <a href="{{ route('contractors.index') }}" class="btn-ghost btn-sm rounded-lg {{ request()->routeIs('contractors.*') ? 'bg-accent text-accent-foreground' : 'text-muted-foreground' }}">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                    {{ __('app.contractors') }}
                </a>

                <div class="mx-2 h-5 w-px bg-border"></div>

                @if (app()->getLocale() === 'ms')
                    <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" class="btn-outline btn-xs rounded-md font-semibold">EN</a>
                @else
                    <a href="{{ request()->fullUrlWithQuery(['lang' => 'ms']) }}" class="btn-outline btn-xs rounded-md font-semibold">BM</a>
                @endif
            </nav>

            {{-- Mobile Menu Toggle --}}
            <button @click="mobileMenu = !mobileMenu" class="inline-flex size-9 items-center justify-center rounded-lg transition-colors hover:bg-accent md:hidden">
                <svg x-show="!mobileMenu" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                <svg x-show="mobileMenu" x-cloak class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenu" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1" class="border-t border-border bg-background px-4 py-3 md:hidden">
            <nav class="flex flex-col gap-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'bg-accent text-foreground' : 'text-muted-foreground hover:bg-accent' }}">{{ __('estimate.title') }}</a>
                <a href="{{ route('contractors.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('contractors.*') ? 'bg-accent text-foreground' : 'text-muted-foreground hover:bg-accent' }}">{{ __('app.contractors') }}</a>
                <div class="my-1 h-px bg-border"></div>
                @if (app()->getLocale() === 'ms')
                    <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" class="px-3 py-2.5 text-sm font-medium text-muted-foreground hover:text-foreground">Switch to English</a>
                @else
                    <a href="{{ request()->fullUrlWithQuery(['lang' => 'ms']) }}" class="px-3 py-2.5 text-sm font-medium text-muted-foreground hover:text-foreground">Tukar ke Bahasa Melayu</a>
                @endif
            </nav>
        </div>
    </header>

    {{-- Main --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="border-t border-border bg-muted/50">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="grid gap-8 sm:grid-cols-3">
                <div>
                    <div class="flex items-center gap-2">
                        <div class="flex size-8 items-center justify-center rounded-lg bg-primary">
                            <svg class="size-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                            </svg>
                        </div>
                        <span class="font-bold">BuildCost</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-muted-foreground">
                        Kalkulator kos pembinaan rumah untuk kawasan Pantai Timur Malaysia.
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold">Pautan</h4>
                    <nav class="mt-3 flex flex-col gap-2">
                        <a href="{{ route('home') }}" class="text-sm text-muted-foreground transition-colors hover:text-foreground">Kalkulator Kos</a>
                        <a href="{{ route('contractors.index') }}" class="text-sm text-muted-foreground transition-colors hover:text-foreground">Direktori Kontraktor</a>
                        <a href="{{ route('contractors.register') }}" class="text-sm text-muted-foreground transition-colors hover:text-foreground">Daftar Kontraktor</a>
                    </nav>
                </div>
                <div>
                    <h4 class="text-sm font-semibold">Kawasan</h4>
                    <div class="mt-3 flex flex-col gap-2 text-sm text-muted-foreground">
                        <span>Kelantan</span>
                        <span>Terengganu</span>
                        <span>Pahang</span>
                    </div>
                </div>
            </div>
            <div class="mt-8 flex flex-col items-center justify-between gap-4 border-t border-border pt-8 sm:flex-row">
                <p class="text-xs text-muted-foreground">&copy; {{ date('Y') }} Builder Cost Calculator — Pantai Timur, Malaysia</p>
                <p class="text-xs text-muted-foreground">Anggaran ini adalah untuk rujukan sahaja. Harga sebenar mungkin berbeza.</p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
