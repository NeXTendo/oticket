<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Organizer workspace' }} · OTicket Business</title>
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link href="https://api.fontshare.com/v2/css?f[]=outfit@300,400,500&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F3EF] text-[#1F1F1D] antialiased">
    <div class="min-h-screen lg:flex">
        <aside class="hidden w-64 shrink-0 flex-col bg-[#1F1F1D] text-[#FAF9F5] lg:fixed lg:inset-y-0 lg:flex">
            <a href="{{ route('dashboard') }}" class="border-b border-white/10 px-6 py-6">
                <span class="text-xl font-extrabold tracking-tight">OTicket<span class="text-[#C7A574]">.</span></span>
                <span class="ml-2 border-l border-white/15 pl-2 text-[9px] font-bold uppercase tracking-[0.2em] text-white/40">Business</span>
                <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.18em] text-white/35">Organizer workspace</span>
            </a>

            <nav class="flex-1 space-y-1 px-3 py-5 text-sm font-semibold">
                @foreach ([['dashboard', 'Overview'], ['events.index', 'Events'], ['series.index', 'Series & Tours'], ['orders.index', 'Orders']] as [$routeName, $label])
                    @php
                        $isActive = request()->routeIs($routeName)
                            || ($routeName === 'events.index' && request()->routeIs('events.show', 'events.edit', 'events.attendees', 'events.check-in'))
                            || ($routeName === 'series.index' && request()->routeIs('series.show'))
                            || ($routeName === 'orders.index' && request()->routeIs('orders.show'));
                    @endphp
                    <a href="{{ route($routeName) }}" class="flex items-center gap-3 rounded-xl px-3 py-3 transition {{ $isActive ? 'bg-white/10 text-white' : 'text-white/55 hover:bg-white/5 hover:text-white' }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $isActive ? 'bg-[#C7A574]' : 'bg-white/20' }}"></span>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-4">
                <p class="truncate px-2 text-xs font-bold">{{ session('api_user.name', 'Organizer account') }}</p>
                <p class="truncate px-2 pt-1 text-[10px] text-white/40">{{ session('api_user.email') }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button class="w-full rounded-xl border border-white/10 px-3 py-2.5 text-left text-xs font-bold text-white/60 transition hover:bg-white/5 hover:text-white">Sign out</button>
                </form>
            </div>
        </aside>

        <div class="min-w-0 flex-1 lg:pl-64">
            <header class="sticky top-0 z-20 border-b border-[#D9D3C9] bg-[#FAF9F5]/95 px-4 py-3 backdrop-blur sm:px-7 lg:px-9">
                <div class="flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="hidden text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#6F6D68] sm:block">OTicket Business</p>
                        <h1 class="truncate text-base font-extrabold tracking-tight sm:mt-0.5 sm:text-lg">{{ $title ?? 'Overview' }}</h1>
                    </div>
                    <a href="{{ route('events.create') }}" class="ot-button-primary shrink-0">
                        <span class="mr-1.5 text-base leading-none">+</span> Create event
                    </a>
                </div>
                <nav class="-mb-3 mt-3 flex gap-1 overflow-x-auto pb-3 text-xs font-bold lg:hidden">
                    @foreach ([['dashboard', 'Overview'], ['events.index', 'Events'], ['series.index', 'Series & Tours'], ['orders.index', 'Orders']] as [$routeName, $label])
                        @php
                            $isActive = request()->routeIs($routeName)
                                || ($routeName === 'events.index' && request()->routeIs('events.show', 'events.edit', 'events.attendees', 'events.check-in'))
                                || ($routeName === 'series.index' && request()->routeIs('series.show'))
                                || ($routeName === 'orders.index' && request()->routeIs('orders.show'));
                        @endphp
                        <a href="{{ route($routeName) }}" class="shrink-0 rounded-lg px-3 py-2 {{ $isActive ? 'bg-[#1F1F1D] text-white' : 'bg-[#F1EBE1] text-[#6F6D68]' }}">{{ $label }}</a>
                    @endforeach
                </nav>
            </header>

            <main class="mx-auto max-w-[1500px] p-4 sm:p-7 lg:p-9">
                @if (session('status'))
                    <div class="mb-5 rounded-xl border border-[#3F6B4A]/25 bg-[#F0F5F1] px-4 py-3 text-sm font-semibold text-[#3F6B4A]">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-[#A64A43]/25 bg-[#FAF0EF] px-4 py-3 text-sm font-semibold text-[#A64A43]">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
