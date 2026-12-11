<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth bg-[#FAF9F5] text-[#1F1F1D]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? "$title — OTicket" : 'OTicket — Tickets made simple.' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'OTicket is Zambia’s universal booking platform for live events, intercity travel, and premium services.' }}">

    {{-- Fonts: Outfit Light (Headings via Fontshare), Manrope (Body) & JetBrains Mono --}}
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link href="https://api.fontshare.com/v2/css?f[]=outfit@300,400,500&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col bg-[#FAF9F5] text-[#1F1F1D] font-sans antialiased">

    <header class="{{ (request()->routeIs('home') || request()->routeIs('events.index')) ? 'fixed inset-x-0 top-0' : 'sticky top-0' }} safe-area-header z-50 px-3 sm:px-5">
        @php
            $sellUrl = route('seller-applications.create');
        @endphp
        <nav class="mx-auto flex w-fit max-w-full items-center gap-1 rounded-full border border-[#E8DDCA]/80 bg-[#FFFCF6]/80 px-2 py-1.5 shadow-[0_12px_35px_-20px_rgba(54,34,21,0.42)] backdrop-blur-xl" aria-label="Main Navigation">
            <a href="{{ route('home') }}" class="shrink-0 rounded-full p-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#493126]" id="nav-logo" aria-label="OTicket Home">
                <x-ot-logo size="sm" />
            </a>
            <a href="{{ route('events.index', ['type' => 'events']) }}"
               class="rounded-full px-2.5 py-1.5 text-xs font-semibold tracking-tight text-[#6F6D68] transition-colors hover:bg-[#F6F0E7] hover:text-[#493126] sm:px-4 sm:text-sm">
                Events
            </a>
            <a href="{{ route('events.index', ['type' => 'travel']) }}"
               class="rounded-full px-2.5 py-1.5 text-xs font-semibold tracking-tight text-[#6F6D68] transition-colors hover:bg-[#F6F0E7] hover:text-[#493126] sm:px-4 sm:text-sm">
                Travel
            </a>
            <a href="{{ $sellUrl }}" class="btn-primary nav-sell-button rounded-full text-xs sm:text-sm">
                Sell
            </a>
        </nav>
    </header>

    {{-- ── Main Page Content ─────────────────────────────────────────────────── --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-12 px-3 pb-5 sm:px-6">
        <div class="mx-auto max-w-7xl rounded-[30px] bg-[#493126] px-5 py-7 text-[#FFFCF6] sm:rounded-[36px] sm:px-9 sm:py-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="max-w-sm">
                    <x-ot-logo size="md" color="text-[#F1D6B2]" textColor="text-[#FFFCF6]" />
                    <p class="mt-3 text-sm leading-relaxed text-[#E8DDCA]">Good plans, great places, and paper-style passes for Zambia.</p>
                </div>
                <nav class="flex flex-wrap gap-2" aria-label="Footer Navigation">
                    <a href="{{ route('events.index') }}" class="rounded-full border border-white/15 px-4 py-2 text-xs font-semibold text-white/85 transition hover:bg-white/10 hover:text-white">Events</a>
                    <a href="{{ route('events.index', ['type' => 'travel']) }}" class="rounded-full border border-white/15 px-4 py-2 text-xs font-semibold text-white/85 transition hover:bg-white/10 hover:text-white">Travel</a>
                    <a href="{{ $sellUrl }}" class="rounded-full border border-white/15 px-4 py-2 text-xs font-semibold text-white/85 transition hover:bg-white/10 hover:text-white">Sell</a>
                </nav>
            </div>
            <div class="mt-7 flex flex-col gap-2 border-t border-white/15 pt-5 text-[11px] font-medium text-[#D8C6B2] sm:flex-row sm:items-center sm:justify-between">
                <span>&copy; {{ date('Y') }} OTicket <span class="px-1">·</span> Tickets made simple.</span>
                <span>Mobile Money ready <span class="px-1">·</span> Lusaka, Zambia</span>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
