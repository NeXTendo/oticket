<x-layouts.app title="Set Up Your Seller Access">
    <section class="mx-auto flex min-h-[65vh] max-w-lg items-center px-4 py-12 sm:px-6">
        <div class="w-full rounded-[30px] border border-[#E8DDCA] bg-[#FFFCF6] p-6 shadow-[0_24px_70px_-42px_rgba(54,34,21,0.5)] sm:p-9">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#A08D7A]">Application approved</span>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-[#38251B]">Set up your seller access</h1>
            <p class="mt-3 text-sm leading-6 text-[#75675B]">
                Welcome, {{ $application->applicant_name }}. Choose a password to open the OTicket organizer workspace for {{ $application->organization_name }}.
            </p>

            @if ($errors->any())
                <div role="alert" class="mt-6 rounded-2xl border border-[#A64A43]/20 bg-[#FAF0EF] p-4 text-sm font-semibold text-[#A64A43]">
                    Please check your password and try again.
                </div>
            @endif

            <form method="POST" action="{{ request()->fullUrl() }}" class="mt-7 space-y-5">
                @csrf
                <div>
                    <label for="password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#493126]">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="input-editorial py-3">
                </div>
                <div>
                    <label for="password-confirmation" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#493126]">Confirm password</label>
                    <input id="password-confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input-editorial py-3">
                </div>
                <button type="submit" class="btn-primary w-full justify-center rounded-full py-3.5 text-sm font-bold">
                    Activate seller access
                </button>
            </form>
        </div>
    </section>
</x-layouts.app>
