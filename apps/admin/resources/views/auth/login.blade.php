<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Administrator sign in · OTicket</title>
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link href="https://api.fontshare.com/v2/css?f[]=outfit@300,400,500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#111923] text-white antialiased">
    <main class="grid min-h-screen lg:grid-cols-[1.1fr_0.9fr]">
        <section class="hidden flex-col justify-between bg-[#18212b] p-12 lg:flex">
            <div>
                <p class="text-2xl font-black">OTicket<span class="text-amber-400">.</span></p>
                <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.25em] text-slate-400">Platform control</p>
            </div>
            <div class="max-w-xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-amber-400">Restricted workspace</p>
                <h1 class="mt-5 text-5xl font-black leading-tight tracking-tight">Run the platform.<br>Protect the experience.</h1>
                <p class="mt-5 max-w-lg text-sm leading-7 text-slate-400">This separate operations app connects to OTicket's protected backend. It does not connect directly to the production database.</p>
            </div>
            <p class="text-xs text-slate-500">Authorized OTicket administrators only.</p>
        </section>

        <section class="flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-md">
                <div class="mb-10 lg:hidden">
                    <p class="text-2xl font-black">OTicket<span class="text-amber-400">.</span></p>
                    <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.25em] text-slate-400">Control centre</p>
                </div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-400">Secure administrator access</p>
                <h2 class="mt-3 text-3xl font-black tracking-tight">Sign in</h2>
                <p class="mt-2 text-sm text-slate-400">Use your OTicket administrator account.</p>

                @if (session('warning'))
                    <p class="mt-5 rounded-xl border border-amber-300/20 bg-amber-300/10 p-3 text-sm text-amber-200">{{ session('warning') }}</p>
                @endif
                @if (session('status'))
                    <p class="mt-5 rounded-xl border border-emerald-300/20 bg-emerald-300/10 p-3 text-sm text-emerald-200">{{ session('status') }}</p>
                @endif
                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-rose-300/20 bg-rose-300/10 p-3 text-sm text-rose-200">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf
                    <label class="block text-xs font-bold text-slate-300">
                        Email address
                        <input name="email" type="email" required autocomplete="username" value="{{ old('email') }}" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white outline-none ring-amber-400/50 placeholder:text-slate-500 focus:ring-2">
                    </label>
                    <label class="block text-xs font-bold text-slate-300">
                        Password
                        <input name="password" type="password" required autocomplete="current-password" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white outline-none ring-amber-400/50 placeholder:text-slate-500 focus:ring-2">
                    </label>
                    <button class="w-full rounded-xl bg-amber-400 px-5 py-3.5 text-sm font-extrabold text-slate-950 transition hover:bg-amber-300">Continue to admin</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
