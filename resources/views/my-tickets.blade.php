<x-layouts.app title="My Tickets — OTicket">
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-10 sm:py-14" x-data="{ activeTicket: null }">

    {{-- Editorial Section Header --}}
    <div class="mb-10 pb-6 border-b border-[#D9D3C9] flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#6F6D68] block mb-1">
                Account &middot; Admission Passes
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#1F1F1D] tracking-tight">
                My Bookings &amp; Tickets
            </h1>
            <p class="text-xs text-[#6F6D68] mt-1">
                Present your digital QR code directly from this screen at the gate entrance for instant verification.
            </p>
        </div>

        <div class="text-xs font-semibold text-[#6F6D68]">
            {{ $tickets->count() }} {{ Str::plural('ticket', $tickets->count()) }} on record
        </div>
    </div>

    @forelse($tickets as $ticket)
    <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl overflow-hidden mb-6 shadow-xs group hover:border-[#1F1F1D] transition-all"
         id="ticket-card-{{ $ticket->id }}">

        {{-- Top Paper Strip --}}
        <div class="bg-[#F1EBE1] border-b border-[#D9D3C9] px-6 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold uppercase tracking-wider text-[#1F1F1D]">
                    {{ $ticket->event->category_label ?? 'Pass' }} &middot; {{ $ticket->ticketType->name }}
                </span>
                @if($ticket->holder_name)
                    <span class="text-xs text-[#6F6D68] font-medium hidden sm:inline">
                        (Holder: <strong class="text-[#1F1F1D]">{{ $ticket->holder_name }}</strong>)
                    </span>
                @endif
            </div>

            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-0.5 rounded {{ $ticket->status === 'valid' ? 'bg-[#EFF6F0] text-[#3F6B4A] border border-[#3F6B4A]/30' : 'bg-[#FAF0EF] text-[#A64A43] border border-[#A64A43]/30' }} font-mono">
                    <span class="w-1.5 h-1.5 rounded-full {{ $ticket->status === 'valid' ? 'bg-[#3F6B4A]' : 'bg-[#A64A43]' }}"></span>
                    {{ strtoupper($ticket->status) }}
                </span>
            </div>
        </div>

        {{-- Ticket Content --}}
        <div class="p-6 sm:p-7 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            
            {{-- Left: Event Details --}}
            <div class="space-y-3 flex-1 min-w-0">
                <h2 class="text-xl sm:text-2xl font-bold text-[#1F1F1D] leading-snug">
                    <a href="{{ route('events.show', $ticket->event->slug) }}" class="hover:underline">
                        {{ $ticket->event->name }}
                    </a>
                </h2>

                <div class="space-y-1.5 text-xs text-[#6F6D68]">
                    <div class="flex items-center gap-2 font-medium">
                        <svg class="w-4 h-4 text-[#1F1F1D]/70 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>{{ $ticket->event->starts_at->format('D, d M Y · H:i') }} CAT</span>
                    </div>
                    <div class="flex items-center gap-2 font-medium">
                        <svg class="w-4 h-4 text-[#1F1F1D]/70 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        <span class="truncate">{{ $ticket->event->venue_name }}</span>
                    </div>
                    @if($ticket->holder_name)
                    <div class="flex items-center gap-2 font-medium text-[#1F1F1D]">
                        <svg class="w-4 h-4 text-[#1F1F1D]/70 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        <span>Attendee: {{ $ticket->holder_name }}</span>
                    </div>
                    @endif
                </div>

                <div class="pt-2">
                    <a href="{{ route('events.show', $ticket->event->slug) }}" class="text-xs font-bold text-[#1F1F1D] hover:underline inline-flex items-center gap-1">
                        View event details &rarr;
                    </a>
                </div>
            </div>

            {{-- Right: Scannable QR Code & Serial Stub --}}
            <div class="shrink-0 flex items-center gap-4 bg-[#FAF9F5] border border-[#D9D3C9] rounded-xl p-3.5 sm:p-4 w-full md:w-auto justify-between md:justify-start">
                
                {{-- Clickable QR Code Preview --}}
                <button type="button"
                        @click="activeTicket = {
                            id: {{ $ticket->id }},
                            code: '{{ $ticket->ticket_code }}',
                            qr: '{{ $ticket->qrCodeDataUri() }}',
                            event: '{{ addslashes($ticket->event->name) }}',
                            type: '{{ addslashes($ticket->ticketType->name) }}',
                            holder: '{{ addslashes($ticket->holder_name ?: auth()->user()->name) }}',
                            venue: '{{ addslashes($ticket->event->venue_name) }}',
                            date: '{{ $ticket->event->starts_at->format('D, d M Y · H:i') }} CAT',
                            status: '{{ $ticket->status }}'
                        }"
                        title="Click to enlarge QR for gate scanning"
                        class="relative group/qr block bg-white border border-[#D9D3C9] rounded-lg p-2 shadow-xs hover:border-[#1F1F1D] transition-transform active:scale-95 cursor-pointer">
                    <img src="{{ $ticket->qrCodeDataUri() }}"
                         alt="QR Code for Ticket {{ $ticket->ticket_code }}"
                         class="w-20 h-20 sm:w-24 sm:h-24 object-contain">
                    <div class="absolute inset-0 bg-black/40 rounded-lg opacity-0 group-hover/qr:opacity-100 flex items-center justify-center transition-opacity text-white text-[10px] font-bold">
                        Enlarge
                    </div>
                </button>

                {{-- Gate Admission Serial & Quick Present Button --}}
                <div class="space-y-2 text-right md:text-left flex-1 md:flex-initial">
                    <div>
                        <span class="text-[9px] uppercase tracking-wider font-extrabold text-[#6F6D68] block">Gate Code</span>
                        <span class="font-mono font-black text-[#1F1F1D] text-base sm:text-lg tracking-wider">{{ $ticket->ticket_code }}</span>
                    </div>

                    <button type="button"
                            @click="activeTicket = {
                                id: {{ $ticket->id }},
                                code: '{{ $ticket->ticket_code }}',
                                qr: '{{ $ticket->qrCodeDataUri() }}',
                                event: '{{ addslashes($ticket->event->name) }}',
                                type: '{{ addslashes($ticket->ticketType->name) }}',
                                holder: '{{ addslashes($ticket->holder_name ?: auth()->user()->name) }}',
                                venue: '{{ addslashes($ticket->event->venue_name) }}',
                                date: '{{ $ticket->event->starts_at->format('D, d M Y · H:i') }} CAT',
                                status: '{{ $ticket->status }}'
                            }"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#1F1F1D] text-[#FAF9F5] hover:bg-[#333330] text-xs font-bold transition-colors shadow-xs">
                        <svg class="w-3.5 h-3.5 text-[#E5A93C]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.008v.008H6.75V6.75zM6.75 16.5h.008v.008H6.75V16.5zM16.5 6.75h.008v.008H16.5V6.75z"/>
                        </svg>
                        <span>Present at Gate</span>
                    </button>
                </div>
            </div>

        </div>

    </div>
    @empty
    <div class="text-center py-24 bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl p-8">
        <div class="w-12 h-12 rounded-full bg-[#F1EBE1] flex items-center justify-center mx-auto mb-4 text-[#6F6D68]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/></svg>
        </div>
        <h2 class="text-lg font-bold text-[#1F1F1D] mb-1">No bookings found</h2>
        <p class="text-sm text-[#6F6D68] max-w-sm mx-auto mb-6">
            You haven't booked any tickets yet. Explore upcoming concerts, travel routes, and services across Zambia.
        </p>
        <a href="{{ route('home') }}" class="btn-primary py-3 px-8 text-sm" id="browse-events">
            Browse All Bookings &rarr;
        </a>
    </div>
    @endforelse

    {{-- ── Fullscreen Gate Admission Presentation Modal ───────────────────────── --}}
    <div x-show="activeTicket !== null"
         x-cloak
         @keydown.escape.window="activeTicket = null"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm"
         style="display: none;">
        
        <div class="relative bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-white/20 animate-scale-up"
             @click.outside="activeTicket = null">
            
            {{-- Close Button --}}
            <button type="button"
                    @click="activeTicket = null"
                    class="absolute top-4 right-4 p-2 rounded-full text-black/50 hover:text-black hover:bg-black/5 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            {{-- Event Title & Badge --}}
            <div class="mb-4">
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest text-[#E5A93C] bg-amber-50 border border-amber-200 px-2.5 py-0.5 rounded-full mb-1"
                      x-text="activeTicket ? activeTicket.type : ''"></span>
                <h3 class="text-lg font-black text-[#1F1F1D] leading-tight line-clamp-2"
                    x-text="activeTicket ? activeTicket.event : ''"></h3>
                <p class="text-xs text-[#6F6D68] mt-1" x-text="activeTicket ? activeTicket.date : ''"></p>
                <p class="text-xs text-[#6F6D68] font-medium" x-text="activeTicket ? activeTicket.venue : ''"></p>
            </div>

            {{-- High-Contrast Large QR Container for Gates --}}
            <div class="bg-white border-2 border-[#1F1F1D] rounded-2xl p-4 my-4 shadow-inner flex flex-col items-center justify-center">
                <img :src="activeTicket ? activeTicket.qr : ''"
                     alt="Gate Admission QR Code"
                     class="w-56 h-56 object-contain">
                <div class="mt-3 flex items-center gap-1.5 text-[11px] font-bold text-[#3F6B4A]">
                    <span class="w-2 h-2 rounded-full bg-[#3F6B4A] animate-ping"></span>
                    <span>Ready for scanner verification</span>
                </div>
            </div>

            {{-- Code & Attendee --}}
            <div class="bg-[#FAF9F5] border border-[#D9D3C9] rounded-xl p-3 mb-4">
                <div class="text-[9px] uppercase tracking-wider font-extrabold text-[#6F6D68]">Serial Admission Code</div>
                <div class="font-mono text-xl font-black text-[#1F1F1D] tracking-widest"
                     x-text="activeTicket ? activeTicket.code : ''"></div>
                <div class="text-xs text-[#6F6D68] mt-1 font-medium"
                     x-text="activeTicket ? ('Attendee: ' + activeTicket.holder) : ''"></div>
            </div>

            <button type="button"
                    @click="activeTicket = null"
                    class="w-full py-3 bg-[#1F1F1D] text-white rounded-xl font-extrabold text-sm hover:bg-[#333330] transition-colors">
                Done
            </button>
        </div>
    </div>

</div>
</x-layouts.app>
