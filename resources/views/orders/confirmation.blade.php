<x-layouts.app title="Booking Confirmed — OTicket">
@php $order->load('tickets.ticketType', 'event', 'user'); @endphp

<div class="max-w-3xl mx-auto px-4 sm:px-6 py-10 sm:py-14">

    {{-- Progression Banner --}}
    <div class="flex items-center justify-between gap-4 mb-8 pb-4 border-b border-[#D9D3C9]">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-[#3F6B4A] text-[#FAF9F5] text-xs font-bold">
                &check;
            </span>
            <span class="text-xs font-bold uppercase tracking-wider text-[#3F6B4A]">
                Payment Verified &amp; Confirmed
            </span>
        </div>

        <div class="flex items-center gap-2 text-xs font-mono font-medium text-[#6F6D68]">
            <span class="text-[#3F6B4A] font-bold">&check; 1. Select</span>
            <span>&rarr;</span>
            <span class="text-[#3F6B4A] font-bold">&check; 2. Details</span>
            <span>&rarr;</span>
            <span class="text-[#3F6B4A] font-bold">&check; 3. Payment</span>
            <span>&rarr;</span>
            <span class="text-[#1F1F1D] font-bold">4. Ticket</span>
        </div>
    </div>

    {{-- Editorial Confirmation Header --}}
    <div class="mb-10 text-center sm:text-left">
        <span class="text-[11px] font-bold uppercase tracking-wider text-[#6F6D68] block mb-1">
            Order Reference: <span class="font-mono text-[#1F1F1D]">{{ $order->order_number }}</span>
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#1F1F1D] tracking-tight">
            Your booking is confirmed.
        </h1>
        <p class="text-sm text-[#6F6D68] mt-2 max-w-xl">
            A confirmation receipt was sent to your registered account. Your official digital admission pass is ready below for gate check-in.
        </p>
    </div>

    {{-- ── DIGITAL TICKET PASSES ─────────────────────────────────────────────── --}}
    <div class="space-y-8 mb-10">
        @foreach($order->tickets as $index => $ticket)
        <div class="bg-[#F1EBE1] border border-[#D9D3C9] rounded-xl overflow-hidden shadow-xs relative print:bg-white print:border-black">

            {{-- Visual Perforation Notches on Desktop --}}
            <div class="hidden sm:block absolute left-0 right-0 top-auto bottom-28 pointer-events-none">
                <div class="relative w-full">
                    <div class="absolute -left-3 -top-3 w-6 h-6 rounded-full bg-[#FAF9F5] border border-[#D9D3C9]"></div>
                    <div class="absolute -right-3 -top-3 w-6 h-6 rounded-full bg-[#FAF9F5] border border-[#D9D3C9]"></div>
                </div>
            </div>

            {{-- Top Strip: Logo & Status --}}
            <div class="p-6 border-b border-[#D9D3C9] flex items-center justify-between gap-4 bg-[#FAF9F5]">
                <div class="flex items-center gap-3">
                    <x-ot-logo size="sm" />
                    <span class="text-[11px] font-mono text-[#6F6D68] uppercase tracking-wider">
                        PASS {{ $index + 1 }} OF {{ $order->tickets->count() }}
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded bg-[#EFF6F0] text-[#3F6B4A] border border-[#3F6B4A]/30 font-mono">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#3F6B4A]"></span>
                        VALID / ACTIVE
                    </span>
                </div>
            </div>

            {{-- Main Info Section --}}
            <div class="p-6 sm:p-8 space-y-6">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#6F6D68] mb-1">
                        {{ $order->event->category_label }} &middot; {{ $ticket->ticketType->name }}
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight leading-snug">
                        {{ $order->event->name }}
                    </h2>
                </div>

                {{-- Ticket Metadata Grid --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 border-t border-[#D9D3C9] text-xs">
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider font-bold text-[#6F6D68] mb-0.5">Date</span>
                        <span class="font-bold text-[#1F1F1D]">{{ $order->event->starts_at->format('D, d M Y') }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider font-bold text-[#6F6D68] mb-0.5">Time</span>
                        <span class="font-bold text-[#1F1F1D]">{{ $order->event->starts_at->format('H:i') }} CAT</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider font-bold text-[#6F6D68] mb-0.5">Venue / Gate</span>
                        <span class="font-bold text-[#1F1F1D] truncate block">{{ $order->event->venue_name }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider font-bold text-[#6F6D68] mb-0.5">Attendee</span>
                        <span class="font-bold text-[#1F1F1D] truncate block">{{ $order->user->name ?? auth()->user()->name }}</span>
                    </div>
                </div>
            </div>

            {{-- Dashed Perforation Line --}}
            <div class="border-t border-dashed border-[#D9D3C9] mx-4 sm:mx-6"></div>

            {{-- QR Code & Stub Section --}}
            <div class="p-6 sm:p-8 bg-[#FAF9F5] flex flex-col sm:flex-row items-center justify-between gap-6">
                <div class="space-y-1 text-center sm:text-left">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#6F6D68]">Gate Admission Code</span>
                    <div class="font-mono text-xl sm:text-2xl font-extrabold text-[#1F1F1D] tracking-widest">
                        {{ $ticket->ticket_code }}
                    </div>
                    <p class="text-xs text-[#6F6D68]">Present this QR code on arrival at the checkpoint.</p>
                </div>

                {{-- Scannable QR Code --}}
                <div class="shrink-0 bg-[#FFFFFF] border border-[#D9D3C9] rounded-lg p-2.5 shadow-xs flex items-center justify-center">
                    <img src="{{ $ticket->qrCodeDataUri() }}" alt="QR Code for {{ $ticket->ticket_code }}" class="w-24 h-24 object-contain">
                </div>
            </div>

        </div>
        @endforeach
    </div>

    {{-- Bottom Actions --}}
    <div class="flex flex-col sm:flex-row items-center gap-3 justify-center sm:justify-start pt-4 border-t border-[#D9D3C9]">
        <a href="{{ route('my-tickets') }}" class="btn-primary py-3 px-6 text-sm w-full sm:w-auto text-center" id="view-my-tickets">
            View All My Tickets
        </a>
        <button type="button" onclick="window.print()" class="btn-secondary py-3 px-6 text-sm w-full sm:w-auto text-center" id="print-tickets">
            <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24-1.03-.42-2.148-.52-3.329m11.6 0c-.1 1.181-.28 2.3-.52 3.329m-10.56 0A20.25 20.25 0 0 0 12 14.25c2.47 0 4.79-.34 6.72-.921m-13.44 0C5.07 14.39 4.8 15.65 4.8 17.25c0 1.25.16 2.37.45 3.33m13.5 0c.29-.96.45-2.08.45-3.33 0-1.6-.27-2.86-.48-3.921M6.75 6.75h10.5a2.25 2.25 0 0 1 2.25 2.25v2.25H4.5V9a2.25 2.25 0 0 1 2.25-2.25Z"/></svg>
            Print / Save PDF
        </button>
        <a href="{{ route('home') }}" class="btn-ghost py-3 px-6 text-sm w-full sm:w-auto text-center" id="discover-more">
            Discover More Bookings &rarr;
        </a>
    </div>

</div>
</x-layouts.app>
