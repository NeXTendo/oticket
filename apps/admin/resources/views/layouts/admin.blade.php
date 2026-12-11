<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'OTicket Admin' }} · OTicket Control</title>
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link href="https://api.fontshare.com/v2/css?f[]=outfit@300,400,500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <div class="min-h-screen lg:flex">
        <aside class="hidden w-72 shrink-0 flex-col bg-[#18212b] text-slate-100 lg:fixed lg:inset-y-0 lg:flex">
            <div class="border-b border-white/10 px-7 py-7">
                <p class="text-xl font-black tracking-tight">OTicket<span class="text-amber-400">.</span></p>
                <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.24em] text-slate-400">Control centre</p>
            </div>
            <nav class="flex-1 space-y-1 px-4 py-6 text-sm font-semibold">
                @foreach ([
                    ['dashboard', 'Overview', '⌂'],
                    ['events.index', 'Events', '◈'],
                    ['orders.index', 'Orders', '▤'],
                    ['organizers.index', 'Organizers', '◎'],
                    ['seller-applications.index', 'Applications', '✦'],
                    ['finance.index', 'Finance', '↗'],
                    ['audit.index', 'Audit trail', '◷'],
                ] as [$routeName, $label, $icon])
                    <a href="{{ route($routeName) }}" class="flex items-center gap-3 rounded-xl px-4 py-3 {{ request()->routeIs($routeName) ? 'bg-white/10 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <span class="w-5 text-center text-base text-amber-400">{{ $icon }}</span>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
            <div class="border-t border-white/10 p-4">
                <p class="truncate px-3 text-xs font-bold text-white">{{ session('api_user.name', 'Platform administrator') }}</p>
                <p class="truncate px-3 pt-1 text-[11px] text-slate-400">{{ session('api_user.email') }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button class="w-full rounded-xl border border-white/10 px-4 py-3 text-left text-xs font-bold text-slate-300 hover:bg-white/5">Sign out</button>
                </form>
            </div>
        </aside>

        <div class="min-w-0 flex-1 lg:pl-72">
            <nav class="flex gap-2 overflow-x-auto border-b border-slate-200 bg-white px-4 py-3 text-xs font-bold lg:hidden">
                @foreach ([
                    ['dashboard', 'Overview'],
                    ['events.index', 'Events'],
                    ['orders.index', 'Orders'],
                    ['organizers.index', 'Organizers'],
                    ['seller-applications.index', 'Applications'],
                    ['finance.index', 'Finance'],
                    ['audit.index', 'Audit'],
                ] as [$routeName, $label])
                    <a href="{{ route($routeName) }}" class="shrink-0 rounded-full px-3 py-2 {{ request()->routeIs($routeName) ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $label }}</a>
                @endforeach
            </nav>

            <main class="mx-auto max-w-[1600px] p-5 sm:p-8 xl:p-10">
                <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500">OTicket · platform operations</p>
                        <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $title ?? 'Overview' }}</h1>
                    </div>
                    <span class="rounded-full border border-slate-200 bg-white px-3 py-2 text-[11px] font-bold text-slate-500">SUPER ADMIN</span>
                </div>

                @if (session('status'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('status') }}</div>
                @endif
                @if (session('warning'))
                    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-900">{{ session('warning') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800">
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
