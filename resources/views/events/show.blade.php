<x-layouts.app :title="$event->name" :metaDescription="Str::limit($event->description, 160)">

@if($isOwnEvent)
    <div class="bg-[#1F1F1D] text-[#FAF9F5] px-4 py-2.5 text-xs font-semibold">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#E5A93C] animate-pulse"></span>
                <span><strong>Organizer Preview Mode:</strong> You are viewing this page as public attendees see it.</span>
            </div>
            <a href="{{ route('organizer.events.show', $event) }}" class="underline hover:text-white flex items-center gap-1 font-bold shrink-0">
                Back to Event Management &rarr;
            </a>
        </div>
    </div>
@endif

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    {{-- Breadcrumb & Back navigation --}}
    <div class="flex items-center justify-between gap-4 mb-6">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#6F6D68] hover:text-[#1F1F1D] transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            <span>Back to bookings</span>
        </a>

        {{-- Booking Flow Progression Indicator --}}
        <div class="hidden sm:flex items-center gap-2 text-xs font-mono font-medium text-[#6F6D68]">
            <span class="text-[#1F1F1D] font-bold">1. Select</span>
            <span>&rarr;</span>
            <span>2. Details</span>
            <span>&rarr;</span>
            <span>3. Payment</span>
            <span>&rarr;</span>
            <span>4. Ticket</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

        {{-- ── LEFT: Experience Details (7 cols) ───────────────────────────────── --}}
        <div class="lg:col-span-7 space-y-8">

            {{-- Cover Image --}}
            @if($event->cover_image_path)
            <div class="aspect-[16/9] w-full rounded-xl overflow-hidden border border-[#D9D3C9] bg-[#F1EBE1] relative">
                <img src="{{ $event->cover_image_path }}"
                     alt="{{ $event->name }}"
                     class="w-full h-full object-cover">
                <div class="absolute bottom-3 left-3">
                    <span class="inline-block bg-[#1F1F1D] text-[#FAF9F5] text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded">
                        {{ $event->category_label }}
                    </span>
                </div>
            </div>
            @endif

            {{-- Header Details --}}
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-[#6F6D68] mb-1">
                    Booking Reference: OT-{{ substr(md5($event->id), 0, 8) }}
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#1F1F1D] tracking-tight leading-tight">
                    {{ $event->name }}
                </h1>
            </div>

            {{-- Structured Editorial Metadata Grid --}}
            <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-[#D9D3C9]">
                    <div class="p-4 sm:p-5 space-y-1">
                        <span class="block text-[10px] uppercase tracking-wider font-bold text-[#6F6D68]">Date &amp; Schedule</span>
                        <div class="text-sm font-bold text-[#1F1F1D]">{{ $event->starts_at->format('l, d F Y') }}</div>
                        <div class="text-[#6F6D68]">
                            Doors open {{ $event->starts_at->format('H:i') }} CAT
                            @if($event->ends_at)
                                &middot; Concludes {{ $event->ends_at->format('H:i') }}
                            @endif
                        </div>
                    </div>

                    <div class="p-4 sm:p-5 space-y-1">
                        <span class="block text-[10px] uppercase tracking-wider font-bold text-[#6F6D68]">Location &amp; Venue</span>
                        <div class="text-sm font-bold text-[#1F1F1D]">{{ $event->venue_name }}</div>
                        <div class="text-[#6F6D68]">{{ $event->venue_address ?? 'Lusaka, Zambia' }}</div>
                    </div>
                </div>

                <div class="border-t border-[#D9D3C9] p-4 sm:p-5 flex items-center justify-between">
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider font-bold text-[#6F6D68]">Official Organiser</span>
                        <span class="text-sm font-semibold text-[#1F1F1D]">{{ $event->organizer->name ?? 'Verified Partner' }}</span>
                    </div>
                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-[#3F6B4A] bg-[#EFF6F0] px-2.5 py-1 rounded border border-[#3F6B4A]/20">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        Verified
                    </span>
                </div>
            </div>

            {{-- Synopsis / Description --}}
            @if($event->description)
            <div class="space-y-3">
                <h2 class="text-lg font-bold text-[#1F1F1D]">About this booking</h2>
                <div class="text-sm text-[#1F1F1D]/80 leading-relaxed space-y-4">
                    <p>{{ $event->description }}</p>
                </div>
            </div>
            @endif

            {{-- Admission & Ticket Policy --}}
            <div class="bg-[#F1EBE1] border border-[#D9D3C9] rounded-xl p-5 space-y-2">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#1F1F1D]">Gate &amp; Check-in Policy</h3>
                <ul class="text-xs text-[#6F6D68] space-y-1.5 list-disc list-inside leading-relaxed">
                    <li>Digital QR tickets are issued immediately following Mobile Money confirmation.</li>
                    <li>Tickets can be shown on any smartphone screen or printed on paper.</li>
                    <li>Each QR code admits one attendee and is scanned once at the entry gate.</li>
                </ul>
            </div>

        </div>

        {{-- ── RIGHT: Ticket Selection (5 cols) ──────────────────────────────── --}}
        <div class="lg:col-span-5">
            <div class="sticky top-24">
                <livewire:ticket-selector :event="$event" />
            </div>
        </div>

    </div>

</div>
</x-layouts.app>
