<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Organizer sign in · OTicket Business</title>
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link href="https://api.fontshare.com/v2/css?f[]=outfit@300,400,500&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F3EF] text-[#1F1F1D] antialiased">
    <main class="grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
        <section class="hidden flex-col justify-between bg-[#1F1F1D] p-10 text-[#FAF9F5] sm:p-14 lg:flex">
            <div>
                <p class="text-2xl font-extrabold tracking-tight">OTicket<span class="text-[#C7A574]">.</span></p>
                <p class="mt-1 text-[9px] font-bold uppercase tracking-[0.22em] text-white/40">Business · Organizer workspace</p>
            </div>
            <div class="max-w-xl">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#C7A574]">Your events, your view</p>
                <h1 class="mt-5 text-5xl font-extrabold leading-tight tracking-tight">Make every<br>show count.</h1>
                <p class="mt-5 max-w-lg text-sm leading-7 text-white/55">A dedicated workspace to create events, manage ticket tiers, follow sales, and admit attendees. Your account only sees its assigned organizer events.</p>
            </div>
            <p class="text-[10px] text-white/35">A separate application, connected to OTicket through its protected API.</p>
        </section>

        <section class="flex items-center justify-center p-5 sm:p-10">
            <div class="w-full max-w-md">
                <div class="mb-10 lg:hidden">
                    <p class="text-2xl font-extrabold tracking-tight">OTicket<span class="text-[#C7A574]">.</span></p>
                    <p class="mt-1 text-[9px] font-bold uppercase tracking-[0.22em] text-[#6F6D68]">Business · Organizer workspace</p>
                </div>
                <div class="ot-card p-6 sm:p-9">
                    <p class="ot-eyebrow">Secure organizer access</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight">Welcome back.</h2>
                    <p class="mt-2 text-sm text-[#6F6D68]">Sign in using the account connected to your organizer profile.</p>

                    @if (session('warning'))
                        <p class="mt-5 rounded-xl border border-[#9A7235]/25 bg-[#FAF4E8] p-3 text-xs font-semibold text-[#9A7235]">{{ session('warning') }}</p>
                    @endif
                    @if (session('status'))
                        <p class="mt-5 rounded-xl border border-[#3F6B4A]/25 bg-[#F0F5F1] p-3 text-xs font-semibold text-[#3F6B4A]">{{ session('status') }}</p>
                    @endif
                    @if ($errors->any())
                        <div class="mt-5 rounded-xl border border-[#A64A43]/25 bg-[#FAF0EF] p-3 text-xs font-semibold text-[#A64A43]">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-5">
                        @csrf
                        <label class="ot-label">Email address
                            <input name="email" type="email" required autocomplete="username" value="{{ old('email') }}" class="ot-input mt-2" placeholder="you@company.com">
                        </label>
                        <label class="ot-label">Password
                            <input name="password" type="password" required autocomplete="current-password" class="ot-input mt-2" placeholder="Your password">
                        </label>
                        <button class="ot-button-primary w-full py-3">Continue to organizer</button>
                    </form>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
