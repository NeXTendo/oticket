<x-layouts.app title="Sign In — OTicket">
<div class="min-h-[75vh] flex items-center justify-center px-4 py-14">
    <div class="w-full max-w-md">

        {{-- Logo & Heading --}}
        <div class="text-center mb-8 space-y-3">
            <div class="flex justify-center">
                <a href="{{ route('home') }}">
                    <x-ot-logo size="lg" />
                </a>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">
                Sign in to your account
            </h1>
            <p class="text-xs sm:text-sm text-[#6F6D68]">
                Access your digital tickets, booking history, and receipts
            </p>
        </div>

        {{-- Form Box --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-7 sm:p-8 shadow-xs">
            @if ($errors->any())
            <div class="bg-[#FAF0EF] border border-[#A64A43]/30 rounded-lg p-4 mb-6 text-[#A64A43] text-xs font-semibold space-y-1">
                @foreach ($errors->all() as $error)
                    <div>&bull; {{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="login-form" class="space-y-4">
                @csrf
                @if(request('redirect'))
                    <input type="hidden" name="redirect" value="{{ request('redirect') }}">
                @endif

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="email">
                        Email Address
                    </label>
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           class="input-editorial py-2.5"
                           placeholder="you@example.com">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D]" for="password">
                            Password
                        </label>
                    </div>
                    <input type="password"
                           name="password"
                           id="password"
                           required
                           class="input-editorial py-2.5"
                           placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary w-full py-3 text-sm font-bold justify-center" id="login-submit">
                        Sign In
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-[#D9D3C9] text-center">
                <p class="text-xs text-[#6F6D68]">
                    Want to sell on OTicket?
                    <a href="{{ route('seller-applications.create') }}" class="font-bold text-[#1F1F1D] hover:underline" id="login-to-register">
                        Apply to sell &rarr;
                    </a>
                </p>
            </div>

            @if(app()->environment('local'))
            <div class="mt-4 pt-3 border-t border-dashed border-[#D9D3C9] text-center">
                <p class="text-[11px] font-mono text-[#6F6D68]">
                    Dev test account: <span class="text-[#1F1F1D] font-bold">customer@oticket.com</span> / <span class="text-[#1F1F1D] font-bold">password</span>
                </p>
            </div>
            @endif
        </div>

    </div>
</div>
</x-layouts.app>
