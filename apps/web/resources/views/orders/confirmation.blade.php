<x-layouts.app title="Booking Confirmed — OTicket">
    <main class="mx-auto max-w-2xl px-4 py-12 sm:px-6 sm:py-16">
        <section class="rounded-2xl border border-[#D9D3C9] bg-white p-6 shadow-xs sm:p-10">
            <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-full bg-[#EFF6F0] text-[#3F6B4A]">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                </svg>
            </div>

            <p class="text-[11px] font-bold uppercase tracking-wider text-[#3F6B4A]">Payment confirmed</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#1F1F1D]">
                Your tickets are in your inbox.
            </h1>
            <p class="mt-3 text-sm leading-6 text-[#6F6D68]">
                We sent all {{ $order->items->sum('quantity') }} tickets for
                <strong class="text-[#1F1F1D]">{{ $order->event->name }}</strong>
                to <strong class="text-[#1F1F1D]">{{ $order->buyer_email ?? $order->user?->email }}</strong>.
                Each ticket, with its own QR code, is included in one email.
            </p>

            <div class="mt-6 rounded-xl bg-[#FAF9F5] p-4 text-xs text-[#6F6D68]">
                <span class="font-bold uppercase tracking-wider">Order reference</span>
                <span class="ml-2 font-mono font-bold text-[#1F1F1D]">{{ $order->order_number }}</span>
            </div>

            <p class="mt-4 text-xs text-[#6F6D68]">
                Can’t find the email? Check your spam or promotions folder.
            </p>

            <a href="{{ route('events.show', $order->event->slug) }}"
               class="btn-primary mt-7 inline-flex justify-center px-6 py-3 text-sm">
                Back to event
            </a>
        </section>
    </main>
</x-layouts.app>
