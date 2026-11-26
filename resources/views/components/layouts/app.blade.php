<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth bg-[#FAF9F5] text-[#1F1F1D]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? "$title — OTicket" : 'OTicket — Tickets made simple.' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'OTicket is Zambia’s universal booking platform for live events, intercity travel, and premium services.' }}">

    {{-- Google Fonts: Manrope (Primary sans) & JetBrains Mono --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col bg-[#FAF9F5] text-[#1F1F1D] font-sans antialiased pb-16 md:pb-0">

    {{-- ── Desktop & Mobile Top Header ────────────────────────────────────────── --}}
    <header class="sticky top-0 z-50 bg-[#FFFFFF] border-b border-[#D9D3C9]" x-data="{ mobileSearch: false, userMenu: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18 gap-4 sm:gap-8">

                {{-- Left: Official OTicket Logo --}}
                <div class="flex items-center gap-8 shrink-0">
                    <a href="{{ route('home') }}" class="focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F1F1D] rounded-md p-1" id="nav-logo" aria-label="OTicket Home">
                        <x-ot-logo size="md" />
                    </a>

                    {{-- Desktop Primary Navigation: Events | Travel | Services --}}
                    <nav class="hidden md:flex items-center gap-1 pl-4 border-l border-[#D9D3C9]" aria-label="Main Navigation">
                        <a href="{{ route('home', ['type' => 'events']) }}"
                           class="px-3.5 py-2 text-sm font-semibold tracking-tight transition-colors rounded-md {{ request('type') === 'events' ? 'text-[#1F1F1D] bg-[#F1EBE1]' : 'text-[#6F6D68] hover:text-[#1F1F1D] hover:bg-[#FAF9F5]' }}">
                            Events
                        </a>
                        <a href="{{ route('home', ['type' => 'travel']) }}"
                           class="px-3.5 py-2 text-sm font-semibold tracking-tight transition-colors rounded-md {{ request('type') === 'travel' ? 'text-[#1F1F1D] bg-[#F1EBE1]' : 'text-[#6F6D68] hover:text-[#1F1F1D] hover:bg-[#FAF9F5]' }}">
                            Travel
                        </a>
                        <a href="{{ route('home', ['type' => 'services']) }}"
                           class="px-3.5 py-2 text-sm font-semibold tracking-tight transition-colors rounded-md {{ request('type') === 'services' ? 'text-[#1F1F1D] bg-[#F1EBE1]' : 'text-[#6F6D68] hover:text-[#1F1F1D] hover:bg-[#FAF9F5]' }}">
                            Services
                        </a>
                    </nav>
                </div>

                {{-- Center / Right: Search & Account --}}
                <div class="flex items-center gap-3 sm:gap-4">

                    {{-- Search Form / Input on Desktop --}}
                    <form action="{{ route('home') }}" method="GET" class="hidden lg:flex items-center relative w-64 xl:w-80">
                        @if(request('type'))
                            <input type="hidden" name="type" value="{{ request('type') }}">
                        @endif
                        <span class="absolute left-3 text-[#6F6D68] pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35"></path>
                            </svg>
                        </span>
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Search events, routes, services..."
                               class="w-full bg-[#FAF9F5] border border-[#D9D3C9] text-xs font-medium text-[#1F1F1D] placeholder-[#6F6D68] rounded-md pl-9 pr-3 py-2 outline-none focus:border-[#1F1F1D] focus:bg-[#FFFFFF] transition-colors">
                    </form>

                    {{-- Mobile Search Toggle Button --}}
                    <button type="button"
                            @click="mobileSearch = !mobileSearch"
                            class="lg:hidden p-2 text-[#6F6D68] hover:text-[#1F1F1D] hover:bg-[#F1EBE1] rounded-md transition-colors"
                            aria-label="Toggle Search">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35"></path>
                        </svg>
                    </button>

                    <div class="h-5 w-px bg-[#D9D3C9] hidden sm:block"></div>

                    {{-- Account Actions --}}
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                    class="flex items-center gap-2.5 px-3 py-1.5 rounded-md hover:bg-[#F1EBE1] text-[#1F1F1D] text-sm font-semibold transition-colors border border-transparent hover:border-[#D9D3C9]"
                                    id="nav-user-menu">
                                <div class="w-7 h-7 rounded-full bg-[#1F1F1D] text-[#FAF9F5] flex items-center justify-center text-xs font-bold font-mono">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <span class="hidden sm:inline-block tracking-tight">{{ explode(' ', auth()->user()->name)[0] }}</span>
                                <svg class="w-3.5 h-3.5 text-[#6F6D68]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                            </button>

                            <div x-show="open"
                                 @click.away="open = false"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 class="absolute right-0 mt-2 w-52 bg-[#FFFFFF] border border-[#D9D3C9] rounded-lg shadow-sm py-1.5 z-50 text-sm">
                                <div class="px-3.5 py-2 border-b border-[#D9D3C9] mb-1">
                                    <div class="font-bold text-[#1F1F1D] truncate">{{ auth()->user()->name }}</div>
                                    <div class="text-xs text-[#6F6D68] truncate">{{ auth()->user()->email }}</div>
                                </div>
                                @if(auth()->user()->organizer)
                                    <a href="{{ route('organizer.dashboard') }}" class="flex items-center gap-2 px-3.5 py-2 text-[#1F1F1D] hover:bg-[#F1EBE1] font-medium transition-colors" id="nav-organizer-dashboard">
                                        <svg class="w-4 h-4 text-[#6F6D68]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                                        Organizer Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('onboarding.organizer') }}" class="flex items-center gap-2 px-3.5 py-2 text-[#6F6D68] hover:bg-[#F1EBE1] hover:text-[#1F1F1D] text-xs font-medium transition-colors" id="nav-become-organizer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                        Become an Organizer
                                    </a>
                                @endif
                                <a href="{{ route('my-tickets') }}" class="flex items-center gap-2 px-3.5 py-2 text-[#1F1F1D] hover:bg-[#F1EBE1] font-medium transition-colors" id="nav-user-tickets">
                                    <svg class="w-4 h-4 text-[#6F6D68]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                                    My Tickets &amp; Bookings
                                </a>
                                <div class="my-1 border-t border-[#D9D3C9]"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 text-left px-3.5 py-2 text-[#A64A43] hover:bg-[#F1EBE1] font-medium transition-colors" id="nav-logout">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                                        Sign out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-xs sm:text-sm font-semibold text-[#1F1F1D] hover:text-[#6F6D68] px-2.5 py-1.5 transition-colors" id="nav-login">
                            Sign in
                        </a>
                        <a href="{{ route('register') }}" class="btn-primary text-xs sm:text-sm px-3.5 py-2" id="nav-register">
                            Get Tickets
                        </a>
                    @endauth

                </div>
            </div>

            {{-- Collapsible Search Bar for Mobile --}}
            <div x-show="mobileSearch" x-cloak class="lg:hidden pb-3 pt-1 border-t border-[#D9D3C9]">
                <form action="{{ route('home') }}" method="GET" class="relative">
                    @if(request('type'))
                        <input type="hidden" name="type" value="{{ request('type') }}">
                    @endif
                    <span class="absolute left-3 top-3 text-[#6F6D68] pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35"></path>
                        </svg>
                    </span>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Search events, travel, services..."
                           class="w-full bg-[#FAF9F5] border border-[#D9D3C9] text-sm text-[#1F1F1D] placeholder-[#6F6D68] rounded-md pl-9 pr-3 py-2.5 outline-none focus:border-[#1F1F1D]">
                </form>
            </div>
        </div>
    </header>

    {{-- ── Main Page Content ─────────────────────────────────────────────────── --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- ── Editorial Minimal Footer ─────────────────────────────────────────── --}}
    <footer class="bg-[#FFFFFF] border-t border-[#D9D3C9] mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-10 lg:gap-12">

                {{-- Brand Column --}}
                <div class="md:col-span-2 space-y-4">
                    <x-ot-logo size="md" />
                    <p class="text-sm font-medium text-[#6F6D68] max-w-sm leading-relaxed">
                        OTicket is Zambia’s universal booking platform. We provide minimal, dependable ticketing for live music, conferences, sports, intercity transport, and concierge services.
                    </p>
                    <div class="pt-2 flex items-center gap-2 text-xs font-semibold text-[#1F1F1D] tracking-wide uppercase">
                        <span class="w-2 h-2 rounded-full bg-[#3F6B4A]"></span>
                        Official Platform &middot; Lusaka, Zambia
                    </div>
                </div>

                {{-- Universal Categories Column --}}
                <div class="space-y-3">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#6F6D68]">Bookings</div>
                    <ul class="space-y-2.5 text-sm font-medium">
                        <li><a href="{{ route('home', ['type' => 'events']) }}" class="text-[#1F1F1D] hover:text-[#6F6D68] transition-colors">Concerts & Festivals</a></li>
                        <li><a href="{{ route('home', ['type' => 'events', 'category' => 'tech']) }}" class="text-[#1F1F1D] hover:text-[#6F6D68] transition-colors">Conferences & Tech</a></li>
                        <li><a href="{{ route('home', ['type' => 'travel']) }}" class="text-[#1F1F1D] hover:text-[#6F6D68] transition-colors">Intercity Coaches</a></li>
                        <li><a href="{{ route('home', ['type' => 'travel']) }}" class="text-[#1F1F1D] hover:text-[#6F6D68] transition-colors">Airport Shuttles</a></li>
                        <li><a href="{{ route('home', ['type' => 'services']) }}" class="text-[#1F1F1D] hover:text-[#6F6D68] transition-colors">Executive Lounges</a></li>
                    </ul>
                </div>

                {{-- Account & Ticketing Column --}}
                <div class="space-y-3">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#6F6D68]">Tickets & Security</div>
                    <ul class="space-y-2.5 text-sm font-medium">
                        <li><a href="{{ route('my-tickets') }}" class="text-[#1F1F1D] hover:text-[#6F6D68] transition-colors">My Digital Tickets</a></li>
                        <li><a href="{{ route('login') }}" class="text-[#1F1F1D] hover:text-[#6F6D68] transition-colors">Attendee Sign In</a></li>
                        <li><a href="{{ route('register') }}" class="text-[#1F1F1D] hover:text-[#6F6D68] transition-colors">Organiser Registration</a></li>
                        <li><span class="text-[#6F6D68]">Instant QR Verification</span></li>
                        <li><span class="text-[#6F6D68]">Offline Ticket Support</span></li>
                    </ul>
                </div>

                {{-- Payment & Trust Column --}}
                <div class="space-y-3">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#6F6D68]">Mobile Money Rails</div>
                    <p class="text-xs text-[#6F6D68] leading-relaxed">
                        Instant, secure settlement with zero bank account requirements.
                    </p>
                    <div class="space-y-1.5 pt-1">
                        <div class="inline-flex items-center gap-2 text-xs font-semibold px-2.5 py-1 rounded bg-[#FAF9F5] border border-[#D9D3C9] text-[#1F1F1D]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#A64A43]"></span> Airtel Money
                        </div>
                        <div class="inline-flex items-center gap-2 text-xs font-semibold px-2.5 py-1 rounded bg-[#FAF9F5] border border-[#D9D3C9] text-[#1F1F1D]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#9A7235]"></span> MTN MoMo
                        </div>
                        <div class="inline-flex items-center gap-2 text-xs font-semibold px-2.5 py-1 rounded bg-[#FAF9F5] border border-[#D9D3C9] text-[#1F1F1D]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#3F6B4A]"></span> Zamtel Kwacha
                        </div>
                    </div>
                </div>

            </div>

            {{-- Editorial Bottom Strip --}}
            <div class="mt-12 pt-8 border-t border-[#D9D3C9] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-medium text-[#6F6D68]">
                <div>
                    &copy; {{ date('Y') }} OTicket. <span class="text-[#1F1F1D] font-semibold">Tickets made simple.</span>
                </div>
                <div class="flex items-center gap-6">
                    <span>Universal Ticketing Platform</span>
                    <span>&middot;</span>
                    <span>Powered by Lipila</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- ── Mobile Bottom Navigation Bar ──────────────────────────────────────── --}}
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-[#FFFFFF] border-t border-[#D9D3C9] px-2 py-1.5 flex items-center justify-around" aria-label="Mobile Navigation">
        {{-- Home --}}
        <a href="{{ route('home') }}"
           class="flex flex-col items-center gap-1 py-1 px-3 rounded text-center {{ request()->routeIs('home') && !request('type') ? 'text-[#1F1F1D] font-bold' : 'text-[#6F6D68] hover:text-[#1F1F1D]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
            </svg>
            <span class="text-[10px]">Home</span>
        </a>

        {{-- Explore / Search --}}
        <a href="{{ route('home') }}#discovery-section"
           class="flex flex-col items-center gap-1 py-1 px-3 rounded text-center {{ request('q') || request('type') ? 'text-[#1F1F1D] font-bold' : 'text-[#6F6D68] hover:text-[#1F1F1D]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"></circle>
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35"></path>
            </svg>
            <span class="text-[10px]">Explore</span>
        </a>

        {{-- Bookings (My Tickets) --}}
        <a href="{{ route('my-tickets') }}"
           class="flex flex-col items-center gap-1 py-1 px-3 rounded text-center {{ request()->routeIs('my-tickets') ? 'text-[#1F1F1D] font-bold' : 'text-[#6F6D68] hover:text-[#1F1F1D]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/>
            </svg>
            <span class="text-[10px]">Bookings</span>
        </a>

        {{-- Account --}}
        @auth
            <a href="{{ route('my-tickets') }}"
               class="flex flex-col items-center gap-1 py-1 px-3 rounded text-center text-[#6F6D68] hover:text-[#1F1F1D]">
                <div class="w-5 h-5 rounded-full bg-[#1F1F1D] text-[#FAF9F5] flex items-center justify-center text-[10px] font-bold">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <span class="text-[10px]">Account</span>
            </a>
        @else
            <a href="{{ route('login') }}"
               class="flex flex-col items-center gap-1 py-1 px-3 rounded text-center {{ request()->routeIs('login') ? 'text-[#1F1F1D] font-bold' : 'text-[#6F6D68] hover:text-[#1F1F1D]' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                </svg>
                <span class="text-[10px]">Account</span>
            </a>
        @endauth
    </nav>

    @livewireScripts
</body>
</html>
