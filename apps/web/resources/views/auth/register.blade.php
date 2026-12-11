<x-layouts.app title="Create Account — OTicket">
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
                Create your account
            </h1>
            <p class="text-xs sm:text-sm text-[#6F6D68]">
                Get instant access to live events, coach travel, and services in Zambia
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

            <form method="POST" action="{{ route('register') }}" id="register-form" class="space-y-4"
                  x-data="{ accountType: '{{ old('account_type', 'attendee') }}' }">
                @csrf
                @if(request('redirect'))
                    <input type="hidden" name="redirect" value="{{ request('redirect') }}">
                @endif

                {{-- Account Type Selector --}}
                <div class="mb-1">
                    <div class="text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-2">I am a…</div>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-3 p-3.5 rounded-xl border-2 cursor-pointer transition-colors"
                               :class="accountType === 'attendee' ? 'border-[#1F1F1D] bg-[#FAF9F5]' : 'border-[#D9D3C9] hover:border-[#6F6D68]'"
                               id="type-attendee-label">
                            <input type="radio" name="account_type" value="attendee" x-model="accountType" class="sr-only">
                            <div class="w-4 h-4 rounded-full border-2 shrink-0 flex items-center justify-center"
                                 :class="accountType === 'attendee' ? 'border-[#1F1F1D] bg-[#1F1F1D]' : 'border-[#D9D3C9]'">
                                <div class="w-2 h-2 rounded-full bg-white" x-show="accountType === 'attendee'"></div>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-[#1F1F1D]">Attendee</div>
                                <div class="text-[10px] text-[#6F6D68]">Buy tickets</div>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-3.5 rounded-xl border-2 cursor-pointer transition-colors"
                               :class="accountType === 'organizer' ? 'border-[#1F1F1D] bg-[#FAF9F5]' : 'border-[#D9D3C9] hover:border-[#6F6D68]'"
                               id="type-organizer-label">
                            <input type="radio" name="account_type" value="organizer" x-model="accountType" class="sr-only">
                            <div class="w-4 h-4 rounded-full border-2 shrink-0 flex items-center justify-center"
                                 :class="accountType === 'organizer' ? 'border-[#1F1F1D] bg-[#1F1F1D]' : 'border-[#D9D3C9]'">
                                <div class="w-2 h-2 rounded-full bg-white" x-show="accountType === 'organizer'"></div>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-[#1F1F1D]">Organizer</div>
                                <div class="text-[10px] text-[#6F6D68]">Sell tickets</div>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="name">
                        Full Name
                    </label>
                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           class="input-editorial py-2.5"
                           placeholder="Mwila Mwansa">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="email">
                        Email Address
                    </label>
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           required
                           class="input-editorial py-2.5"
                           placeholder="you@example.com">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="password">
                        Password
                    </label>
                    <input type="password"
                           name="password"
                           id="password"
                           required
                           class="input-editorial py-2.5"
                           placeholder="Minimum 8 characters">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="password_confirmation">
                        Confirm Password
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           id="password_confirmation"
                           required
                           class="input-editorial py-2.5"
                           placeholder="Re-enter password">
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary w-full py-3 text-sm font-bold justify-center" id="register-submit">
                        Create Account &rarr;
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-[#D9D3C9] text-center">
                <p class="text-xs text-[#6F6D68]">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-bold text-[#1F1F1D] hover:underline" id="register-to-login">
                        Sign in &rarr;
                    </a>
                </p>
            </div>
        </div>

    </div>
</div>
</x-layouts.app>
