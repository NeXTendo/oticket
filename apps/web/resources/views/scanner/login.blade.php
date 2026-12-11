<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#121211]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <title>OTicket Scanner Portal — Staff Sign In</title>
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link href="https://api.fontshare.com/v2/css?f[]=outfit@300,400,500&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex flex-col justify-between text-[#FAF9F5] font-sans antialiased p-4 sm:p-6 selection:bg-[#E5A93C] selection:text-black">

    {{-- Top Bar --}}
    <div class="flex items-center justify-between py-2">
        <div class="flex items-center gap-2">
            <x-ot-logo size="sm" color="text-[#FAF9F5]" textColor="text-[#FAF9F5]" />
            <span class="text-[10px] font-bold uppercase tracking-widest text-white/35 border-l border-white/10 pl-2">Scanner</span>
        </div>
        <span class="text-[11px] font-semibold text-white/40">Event Operations</span>
    </div>

    {{-- Main Container --}}
    <main class="w-full max-w-sm mx-auto my-auto py-8">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-white/5 border border-white/10 mb-4 text-[#E5A93C]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-white">Event Staff Sign In</h1>
            <p class="text-xs text-white/50 mt-1.5 leading-relaxed">
                Enter the staff credential code and PIN provided by your event organizer.
            </p>
        </div>

        @if(session('info'))
            <div class="mb-6 p-3.5 rounded-xl bg-white/5 border border-white/10 text-xs text-white/80 text-center">
                {{ session('info') }}
            </div>
        @endif

        <form method="POST" action="{{ route('scanner.login') }}" class="space-y-4">
            @csrf

            {{-- Staff Code --}}
            <div>
                <label for="staff_code" class="block text-[11px] font-bold uppercase tracking-wider text-white/60 mb-1.5">
                    Staff Identifier Code
                </label>
                <input type="text"
                       name="staff_code"
                       id="staff_code"
                       value="{{ old('staff_code') }}"
                       required
                       autofocus
                       autocomplete="off"
                       placeholder="e.g. SCN-8F92A1"
                       class="w-full bg-[#1F1F1D] border border-white/10 text-white font-mono text-base font-bold uppercase tracking-wider px-4 py-3 rounded-xl outline-none focus:border-[#E5A93C] transition-colors placeholder:text-white/20 placeholder:normal-case placeholder:font-sans placeholder:text-sm">
                @error('staff_code')
                    <p class="text-xs text-[#E56353] mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Access PIN --}}
            <div>
                <label for="access_pin" class="block text-[11px] font-bold uppercase tracking-wider text-white/60 mb-1.5">
                    Access PIN
                </label>
                <input type="password"
                       name="access_pin"
                       id="access_pin"
                       required
                       inputmode="numeric"
                       placeholder="••••"
                       class="w-full bg-[#1F1F1D] border border-white/10 text-white font-mono text-lg font-bold tracking-widest px-4 py-3 rounded-xl outline-none focus:border-[#E5A93C] transition-colors placeholder:text-white/20">
                @error('access_pin')
                    <p class="text-xs text-[#E56353] mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full py-3.5 px-4 bg-[#FAF9F5] text-[#1F1F1D] hover:bg-[#F1EBE1] font-extrabold text-sm rounded-xl transition-all shadow-sm flex items-center justify-center gap-2 mt-6"
                    id="scanner-login-btn">
                <span>Unlock Scanner Terminal</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                </svg>
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-white/5 text-center">
            <p class="text-[11px] text-white/40">
                Need scanner credentials? Request your event manager to allocate staff access.
            </p>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="text-center py-3 text-[11px] text-white/25">
        OTicket Gate Operations &middot; Cryptographically bound &middot; Lusaka, Zambia
    </footer>

</body>
</html>
