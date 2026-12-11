<x-layouts.app title="Set Up Your Organizer Profile">
<div class="min-h-[80vh] flex items-center justify-center px-4 py-14">
    <div class="w-full max-w-xl">

        {{-- Progress indicator --}}
        <div class="flex items-center gap-2 mb-8 justify-center">
            <span class="w-8 h-1.5 rounded-full bg-[#1F1F1D]"></span>
            <span class="w-8 h-1.5 rounded-full bg-[#1F1F1D]"></span>
        </div>

        {{-- Header --}}
        <div class="text-center mb-10">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#F1EBE1] border border-[#D9D3C9] text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-4">
                Organizer Setup
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#1F1F1D] tracking-tight leading-snug">
                Set up your organizer profile
            </h1>
            <p class="mt-3 text-sm text-[#6F6D68] leading-relaxed max-w-sm mx-auto">
                This profile represents your brand on OTicket. Attendees will see this information when they discover and book your events.
            </p>
        </div>

        {{-- Form Card --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl shadow-sm overflow-hidden">

            @if ($errors->any())
                <div class="bg-[#FAF0EF] border-b border-[#A64A43]/30 p-4 text-[#A64A43] text-xs font-semibold space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>&bull; {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST"
                  action="{{ route('onboarding.organizer') }}"
                  enctype="multipart/form-data"
                  id="organizer-onboarding-form"
                  class="p-7 sm:p-9 space-y-6">
                @csrf

                {{-- Section: Brand Identity --}}
                <div class="space-y-5">
                    <div class="pb-3 border-b border-[#D9D3C9]">
                        <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">Brand Identity</div>
                    </div>

                    {{-- Organizer Name --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="org-name">
                            Organization / Brand Name <span class="text-[#A64A43]">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               id="org-name"
                               value="{{ old('name', $organizer->name) }}"
                               required
                               class="input-editorial py-3"
                               placeholder="e.g. Lusaka Arts Collective, ZamTrips Ltd">
                        <p class="text-[11px] text-[#6F6D68] mt-1.5">This is your public brand name visible to all attendees.</p>
                    </div>

                    {{-- Logo Upload --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-2" for="logo_file">
                            Brand Logo <span class="text-[#6F6D68] font-medium normal-case tracking-normal">(optional)</span>
                        </label>
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-xl border border-[#D9D3C9] bg-[#FAF9F5] flex items-center justify-center text-[#6F6D68] overflow-hidden shrink-0"
                                 id="logo-preview-wrap">
                                @if($organizer->logo_path)
                                    <img src="{{ $organizer->logo_path }}" class="w-full h-full object-cover" alt="Logo" id="logo-preview">
                                @else
                                    <svg class="w-7 h-7" id="logo-placeholder-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1">
                                <label for="logo_file" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-[#D9D3C9] bg-[#FAF9F5] text-xs font-semibold text-[#1F1F1D] hover:bg-[#F1EBE1] transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                    </svg>
                                    Upload Logo
                                </label>
                                <input type="file" name="logo_file" id="logo_file" accept="image/*" class="sr-only"
                                       onchange="previewLogo(this)">
                                <p class="text-[11px] text-[#6F6D68] mt-1.5">PNG, JPG or SVG. Max 3MB. Square crop recommended.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section: Contact Details --}}
                <div class="space-y-5">
                    <div class="pb-3 border-b border-[#D9D3C9]">
                        <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">Contact Details</div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="contact_email">
                                Contact Email <span class="text-[#A64A43]">*</span>
                            </label>
                            <input type="email"
                                   name="contact_email"
                                   id="contact_email"
                                   value="{{ old('contact_email', $organizer->contact_email ?? $user->email) }}"
                                   required
                                   class="input-editorial py-3"
                                   placeholder="events@yourbrand.com">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="contact_phone">
                                Contact Phone <span class="text-[#A64A43]">*</span>
                            </label>
                            <input type="tel"
                                   name="contact_phone"
                                   id="contact_phone"
                                   value="{{ old('contact_phone', $organizer->contact_phone ?? $user->phone) }}"
                                   required
                                   class="input-editorial py-3"
                                   placeholder="+260 97 1234 567">
                        </div>
                    </div>
                </div>

                {{-- Section: Payouts --}}
                <div class="space-y-5">
                    <div class="pb-3 border-b border-[#D9D3C9]">
                        <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">Payout Account</div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="payout_account">
                            Mobile Money Number <span class="text-[#A64A43]">*</span>
                        </label>
                        <input type="text"
                               name="payout_account"
                               id="payout_account"
                               value="{{ old('payout_account', $organizer->payout_account) }}"
                               required
                               class="input-editorial py-3"
                               placeholder="e.g. 0971234567 (Airtel / MTN / Zamtel)">
                        <p class="text-[11px] text-[#6F6D68] mt-1.5">All ticket sales will be settled to this mobile money number. OTicket will confirm applicable platform rates before sales begin.</p>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="pt-2">
                    <button type="submit"
                            class="btn-primary w-full py-3.5 text-sm font-bold justify-center"
                            id="organizer-onboarding-submit">
                        Save Profile &amp; Create My First Event &rarr;
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

<script>
function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const wrap = document.getElementById('logo-preview-wrap');
            wrap.innerHTML = '<img src="' + e.target.result + '" class="w-full h-full object-cover" alt="Logo preview">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</x-layouts.app>
