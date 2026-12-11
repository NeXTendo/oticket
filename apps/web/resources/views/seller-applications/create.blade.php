<x-layouts.app title="Sell on OTicket">
    <section class="mx-auto grid max-w-6xl gap-10 px-4 py-10 sm:px-6 sm:py-16 lg:grid-cols-[0.85fr_1.15fr] lg:items-start">
        <div class="lg:sticky lg:top-28">
            <span class="inline-flex rounded-full border border-[#E8DDCA] bg-[#F6F0E7] px-3.5 py-2 text-[11px] font-bold uppercase tracking-[0.16em] text-[#75675B]">
                For event makers
            </span>
            <h1 class="mt-5 max-w-xl text-4xl font-extrabold leading-[1.02] tracking-[-0.05em] text-[#38251B] sm:text-6xl">
                Bring your next big moment to OTicket.
            </h1>
            <p class="mt-5 max-w-lg text-sm leading-7 text-[#75675B] sm:text-base">
                Tell us about your team and the experiences you create. We review every application before opening seller access.
            </p>

            <div class="mt-8 grid gap-3">
                <div class="rounded-[22px] border border-[#E8DDCA] bg-[#FFFCF6] p-5">
                    <span class="text-xs font-bold uppercase tracking-[0.14em] text-[#A08D7A]">01 · Apply</span>
                    <p class="mt-2 text-sm leading-6 text-[#493126]">Share your contact details, public profile and upcoming plans.</p>
                </div>
                <div class="rounded-[22px] border border-[#E8DDCA] bg-[#FFFCF6] p-5">
                    <span class="text-xs font-bold uppercase tracking-[0.14em] text-[#A08D7A]">02 · Review</span>
                    <p class="mt-2 text-sm leading-6 text-[#493126]">Our team reviews your information before approving seller access.</p>
                </div>
                <div class="rounded-[22px] border border-[#E8DDCA] bg-[#FFFCF6] p-5">
                    <span class="text-xs font-bold uppercase tracking-[0.14em] text-[#A08D7A]">03 · Get started</span>
                    <p class="mt-2 text-sm leading-6 text-[#493126]">Approved sellers receive an email to activate their workspace.</p>
                </div>
            </div>
        </div>

        <div class="rounded-[30px] border border-[#E8DDCA] bg-[#FFFCF6] p-5 shadow-[0_24px_70px_-42px_rgba(54,34,21,0.5)] sm:rounded-[36px] sm:p-8">
            <div class="mb-7">
                <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#A08D7A]">Seller application</span>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-[#38251B]">A little about you</h2>
                <p class="mt-2 text-sm leading-6 text-[#75675B]">All fields are required so we can review your application.</p>
            </div>

            @if (session('success'))
                <div role="status" class="mb-6 rounded-2xl border border-[#3F6B4A]/20 bg-[#EFF6F0] p-4 text-sm font-semibold text-[#3F6B4A]">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-6 rounded-2xl border border-[#A64A43]/20 bg-[#FAF0EF] p-4 text-sm font-semibold text-[#A64A43]">
                    Please review the highlighted fields and try again.
                </div>
            @endif

            <form method="POST" action="{{ route('seller-applications.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="applicant-name" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#493126]">Your name</label>
                    <input id="applicant-name" name="applicant_name" value="{{ old('applicant_name') }}" autocomplete="name" required class="input-editorial py-3" placeholder="The person we’ll contact">
                    @error('applicant_name') <p class="mt-1.5 text-xs font-semibold text-[#A64A43]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="organization-name" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#493126]">Organization or brand</label>
                    <input id="organization-name" name="organization_name" value="{{ old('organization_name') }}" required class="input-editorial py-3" placeholder="The name your audience knows">
                    @error('organization_name') <p class="mt-1.5 text-xs font-semibold text-[#A64A43]">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="application-email" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#493126]">Email</label>
                        <input id="application-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required class="input-editorial py-3" placeholder="you@example.com">
                        @error('email') <p class="mt-1.5 text-xs font-semibold text-[#A64A43]">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="application-phone" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#493126]">Phone / WhatsApp</label>
                        <input id="application-phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required class="input-editorial py-3" placeholder="+260 97 123 4567">
                        @error('phone') <p class="mt-1.5 text-xs font-semibold text-[#A64A43]">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="social-handle" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#493126]">Social profile or website</label>
                    <input id="social-handle" name="social_handle" value="{{ old('social_handle') }}" required class="input-editorial py-3" placeholder="@yourbrand or a public link">
                    <p class="mt-1.5 text-[11px] text-[#8A7865]">A public page helps us understand the events you run.</p>
                    @error('social_handle') <p class="mt-1.5 text-xs font-semibold text-[#A64A43]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="event-description" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#493126]">What do you host?</label>
                    <textarea id="event-description" name="event_description" rows="5" required class="input-editorial resize-y py-3" placeholder="Tell us what you host, the approximate audience size, and what you have coming up.">{{ old('event_description') }}</textarea>
                    @error('event_description') <p class="mt-1.5 text-xs font-semibold text-[#A64A43]">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-primary w-full justify-center rounded-full py-3.5 text-sm font-bold">
                    Send application <span aria-hidden="true">→</span>
                </button>
            </form>
        </div>
    </section>
</x-layouts.app>
