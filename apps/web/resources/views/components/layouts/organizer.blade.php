@props([
    'title'           => null,
    'metaDescription' => null,
    'event'           => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? "$title — OTicket Business" : 'OTicket Business' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'OTicket organizer dashboard — manage events, sales, and attendees.' }}">
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link href="https://api.fontshare.com/v2/css?f[]=outfit@300,400,500&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full bg-[#F5F3EF] text-[#1F1F1D] font-sans antialiased" x-data="{ sidebarOpen: false }">

<div class="flex h-full min-h-screen">

    {{-- Mobile overlay --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

    {{-- ── Sidebar ──────────────────────────────────────────────────────── --}}
    <aside class="fixed inset-y-0 left-0 z-40 flex flex-col w-60 bg-[#1F1F1D] text-[#FAF9F5] shrink-0 transition-transform duration-200 lg:translate-x-0 lg:static lg:z-auto"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        {{-- Brand --}}
        <div class="flex items-center justify-between h-14 px-4 border-b border-white/10 shrink-0">
            <a href="{{ route('organizer.dashboard') }}" class="flex items-center gap-2.5 focus:outline-none">
                <x-ot-logo size="sm" color="text-[#FAF9F5]" textColor="text-[#FAF9F5]" />
                <span class="text-[10px] font-bold uppercase tracking-widest text-white/30 border-l border-white/10 pl-2.5 leading-none">Business</span>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden p-1 text-white/40 hover:text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto py-3 px-2 space-y-0.5 text-sm">

            {{-- Event-scoped sub-nav (shown when inside a specific event) --}}
            @if($event)
                <a href="{{ route('organizer.events.index') }}"
                   class="flex items-center gap-2 px-3 py-1.5 text-white/40 hover:text-white text-xs font-semibold transition-colors rounded-md mb-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
                    </svg>
                    All Events
                </a>
                <div class="px-3 pt-1 pb-2">
                    <div class="text-[10px] font-bold uppercase tracking-widest text-white/25 mb-2 truncate">{{ Str::limit($event->name, 22) }}</div>
                    @foreach([
                        ['label' => 'Overview',         'route' => 'organizer.events.show'],
                        ['label' => 'Orders',           'route' => 'organizer.events.orders'],
                        ['label' => 'Attendees',        'route' => 'organizer.events.attendees'],
                        ['label' => 'Check-in Station', 'route' => 'organizer.events.checkin'],
                        ['label' => 'Staff & Scanners', 'route' => 'organizer.events.staff'],
                        ['label' => 'Edit',             'route' => 'organizer.events.edit'],
                    ] as $item)
                        <a href="{{ route($item['route'], $event) }}"
                           class="flex items-center px-2 py-1.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs($item['route']) ? 'bg-white/10 text-white' : 'text-white/55 hover:text-white hover:bg-white/5' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>
                <div class="my-2 border-t border-white/10"></div>
            @endif

            {{-- Dashboard --}}
            <a href="{{ route('organizer.dashboard') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-semibold transition-colors {{ request()->routeIs('organizer.dashboard') ? 'bg-white/10 text-white' : 'text-white/55 hover:text-white hover:bg-white/5' }}"
               id="sidebar-dashboard">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                </svg>
                Dashboard
            </a>

            {{-- EVENTS --}}
            <div class="pt-5">
                <div class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-white/25">Events</div>
                <a href="{{ route('organizer.events.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-semibold transition-colors {{ request()->routeIs('organizer.events.index') ? 'bg-white/10 text-white' : 'text-white/55 hover:text-white hover:bg-white/5' }}"
                   id="sidebar-events">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5"/>
                    </svg>
                    Events
                </a>
            </div>

            {{-- SALES --}}
            <div class="pt-5">
                <div class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-white/25">Sales</div>
                <a href="{{ route('organizer.orders') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-semibold transition-colors {{ request()->routeIs('organizer.orders') ? 'bg-white/10 text-white' : 'text-white/55 hover:text-white hover:bg-white/5' }}"
                   id="sidebar-orders">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/>
                    </svg>
                    Orders
                </a>
                <a href="{{ route('organizer.attendees') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-semibold transition-colors {{ request()->routeIs('organizer.attendees') ? 'bg-white/10 text-white' : 'text-white/55 hover:text-white hover:bg-white/5' }}"
                   id="sidebar-attendees">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                    Attendees
                </a>
            </div>

            {{-- TOOLS --}}
            <div class="pt-5">
                <div class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-white/25">Tools</div>
                <a href="{{ route('organizer.checkin') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-semibold transition-colors {{ request()->routeIs('organizer.checkin') ? 'bg-white/10 text-white' : 'text-white/55 hover:text-white hover:bg-white/5' }}"
                   id="sidebar-checkin">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
                    </svg>
                    Check-in
                </a>
            </div>

        </nav>

        {{-- User footer --}}
        <div class="shrink-0 border-t border-white/10 p-3" x-data="{ open: false }">
            <button @click="open = !open"
                    class="w-full flex items-center gap-3 px-2 py-2 rounded-lg hover:bg-white/5 transition-colors text-left"
                    id="sidebar-user-btn">
                <div class="w-7 h-7 rounded-full bg-white/10 flex items-center justify-center text-xs font-bold shrink-0">
                    {{ substr(auth()->user()->name ?? 'O', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? '' }}</div>
                    <div class="text-[10px] text-white/35 truncate">{{ auth()->user()->organizer->name ?? 'Organizer' }}</div>
                </div>
                <svg class="w-3.5 h-3.5 text-white/25 shrink-0 transition-transform duration-150" :class="open && 'rotate-180'"
                     fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                </svg>
            </button>
            <div x-show="open" x-cloak class="mt-1 space-y-0.5">
                <a href="{{ route('home') }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold text-white/40 hover:text-white hover:bg-white/5 transition-colors"
                   id="sidebar-public-site">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                    </svg>
                    Public site
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold text-[#A64A43]/70 hover:text-[#A64A43] hover:bg-white/5 transition-colors"
                            id="sidebar-logout">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                        </svg>
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ── Main content ─────────────────────────────────────────────────── --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        {{-- Top bar --}}
        <header class="sticky top-0 z-20 flex items-center h-14 px-4 sm:px-6 bg-[#FAF9F5] border-b border-[#D9D3C9] gap-4 shrink-0">
            <button @click="sidebarOpen = true"
                    class="lg:hidden p-2 -ml-1 text-[#6F6D68] hover:text-[#1F1F1D] hover:bg-[#F1EBE1] rounded-md transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                </svg>
            </button>
            <div class="flex-1 min-w-0">
                @isset($title)
                    <span class="text-sm font-bold text-[#1F1F1D] truncate">{{ $title }}</span>
                @endisset
            </div>
            <div class="flex items-center gap-3 shrink-0">
                @if(auth()->user()->organizer?->status === 'active')
                    <span class="hidden sm:flex items-center gap-1.5 text-[10px] font-bold text-[#3F6B4A]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#3F6B4A] animate-pulse"></span>Active
                    </span>
                @endif
                <a href="{{ route('organizer.events.create') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#1F1F1D] text-[#FAF9F5] text-xs font-bold hover:bg-[#3A3A38] transition-colors"
                   id="topbar-create-event">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    <span class="hidden sm:inline">Create Event</span>
                </a>
            </div>
        </header>

        {{-- Flash messages --}}
        @if(session('success') || session('error'))
            <div class="px-4 sm:px-6 pt-4 pb-0">
                @if(session('success'))
                    <div class="flex items-center gap-3 bg-[#F0F5F1] border border-[#3F6B4A]/30 rounded-xl px-4 py-3 text-[#3F6B4A] text-sm font-semibold">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="flex items-center gap-3 bg-[#FAF0EF] border border-[#A64A43]/30 rounded-xl px-4 py-3 text-[#A64A43] text-sm font-semibold">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        @endif

        {{-- Page slot --}}
        <main class="flex-1 overflow-y-auto">
            {{ $slot }}
        </main>
    </div>

</div>

@livewireScripts
</body>
</html>
