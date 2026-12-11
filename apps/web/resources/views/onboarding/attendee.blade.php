<x-layouts.app title="Welcome to OTicket">
<div class="min-h-[80vh] flex items-center justify-center px-4 py-14">
    <div class="w-full max-w-lg">

        {{-- Progress indicator --}}
        <div class="flex items-center gap-2 mb-8 justify-center">
            <span class="w-8 h-1.5 rounded-full bg-[#1F1F1D]"></span>
            <span class="w-8 h-1.5 rounded-full bg-[#D9D3C9]"></span>
        </div>

        {{-- Header --}}
        <div class="text-center mb-10">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#F1EBE1] border border-[#D9D3C9] text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-4">
                Step 1 of 2 — Your Profile
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#1F1F1D] tracking-tight leading-snug">
                Welcome, {{ explode(' ', $user->name)[0] }}.
            </h1>
            <p class="mt-3 text-sm text-[#6F6D68] leading-relaxed max-w-sm mx-auto">
                Tell us a little about yourself so we can personalise your OTicket experience.
            </p>
        </div>

        {{-- Form Card --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl p-7 sm:p-9 shadow-sm">

            @if ($errors->any())
                <div class="bg-[#FAF0EF] border border-[#A64A43]/30 rounded-lg p-4 mb-6 text-[#A64A43] text-xs font-semibold space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>&bull; {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('onboarding.attendee') }}" id="attendee-onboarding-form" class="space-y-5">
                @csrf

                {{-- Phone --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="phone">
                        Phone Number <span class="text-[#6F6D68] font-medium normal-case tracking-normal">(optional)</span>
                    </label>
                    <input type="tel"
                           name="phone"
                           id="phone"
                           value="{{ old('phone', $user->phone) }}"
                           class="input-editorial py-3"
                           placeholder="+260 97 1234 567">
                    <p class="text-[11px] text-[#6F6D68] mt-1.5">For booking confirmations and mobile money receipts.</p>
                </div>

                {{-- City --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="city">
                        City <span class="text-[#6F6D68] font-medium normal-case tracking-normal">(optional)</span>
                    </label>
                    <input type="text"
                           name="city"
                           id="city"
                           value="{{ old('city', $user->city) }}"
                           class="input-editorial py-3"
                           placeholder="Lusaka, Ndola, Livingstone…">
                    <p class="text-[11px] text-[#6F6D68] mt-1.5">Helps us surface events near you.</p>
                </div>

                {{-- Submit --}}
                <div class="pt-3">
                    <button type="submit"
                            class="btn-primary w-full py-3.5 text-sm font-bold justify-center"
                            id="attendee-onboarding-submit">
                        Continue to OTicket &rarr;
                    </button>
                </div>

            </form>
        </div>

        {{-- Skip link --}}
        <div class="mt-5 text-center">
            <form method="POST" action="{{ route('onboarding.attendee') }}">
                @csrf
                <button type="submit" class="text-xs text-[#6F6D68] hover:text-[#1F1F1D] transition-colors underline underline-offset-2" id="attendee-skip">
                    Skip for now, take me to OTicket
                </button>
            </form>
        </div>

    </div>
</div>
</x-layouts.app>
