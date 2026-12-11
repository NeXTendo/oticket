<x-layouts.organizer :title="'Attendees — ' . $event->name" :event="$event">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    {{-- Breadcrumb & Title --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-[#6F6D68] mb-1">
                <a href="{{ route('organizer.events.show', $event) }}" class="hover:text-[#1F1F1D]">{{ $event->name }}</a>
                <span>/</span>
                <span class="text-[#1F1F1D]">Attendees</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">Guest List &amp; Attendees</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('organizer.events.checkin', $event) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#1F1F1D] text-[#FAF9F5] text-xs font-bold hover:bg-[#3A3A38] transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
                </svg>
                Launch Check-in Station
            </a>
        </div>
    </div>

    {{-- Event Navigation Tabs --}}
    <div class="flex items-center gap-2 border-b border-[#D9D3C9] mb-8 overflow-x-auto text-xs font-semibold pb-px">
        <a href="{{ route('organizer.events.show', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Overview
        </a>
        <a href="{{ route('organizer.events.orders', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Orders
        </a>
        <a href="{{ route('organizer.events.attendees', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-[#1F1F1D] text-[#1F1F1D] font-bold">
            Attendees ({{ $tickets->count() }})
        </a>
        <a href="{{ route('organizer.events.checkin', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Check-in Station
        </a>
        <a href="{{ route('organizer.events.staff', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Staff &amp; Scanners
        </a>
    </div>

    {{-- Stats Row --}}
    @php
        $checkedInCount = $tickets->where('status', 'used')->count();
        $totalCount     = $tickets->count();
        $checkinRate    = $totalCount > 0 ? round(($checkedInCount / $totalCount) * 100) : 0;
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Total Issued Tickets</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">{{ number_format($totalCount) }}</div>
            <div class="text-xs text-[#6F6D68] mt-1">Confirmed attendees</div>
        </div>
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Checked In</div>
            <div class="text-3xl font-extrabold text-[#3F6B4A] tracking-tight">{{ number_format($checkedInCount) }}</div>
            <div class="text-xs text-[#6F6D68] mt-1">{{ $checkinRate }}% attendance rate</div>
        </div>
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Awaiting Entry</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">{{ number_format($totalCount - $checkedInCount) }}</div>
            <div class="text-xs text-[#6F6D68] mt-1">Pending arrival at gates</div>
        </div>
    </div>

    {{-- Attendees Table --}}
    <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden" x-data="{ search: '' }">
        <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="text-xs font-bold text-[#1F1F1D]">Attendee List</div>
            <input type="text"
                   x-model="search"
                   placeholder="Search by ticket code, name or email..."
                   class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-lg px-3 py-1.5 text-xs text-[#1F1F1D] placeholder-[#6F6D68] outline-none focus:border-[#1F1F1D] w-full sm:w-72">
        </div>

        @if($tickets->isEmpty())
            <div class="px-6 py-16 text-center text-xs text-[#6F6D68]">
                No attendees have purchased tickets yet.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#D9D3C9] bg-[#FAF9F5]/50 text-[10px] font-bold uppercase tracking-widest text-[#6F6D68]">
                            <th class="px-6 py-3.5">Ticket Code</th>
                            <th class="px-4 py-3.5">Attendee</th>
                            <th class="px-4 py-3.5">Ticket Tier</th>
                            <th class="px-4 py-3.5">Check-in Status</th>
                            <th class="px-6 py-3.5 text-right">Checked In At</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D9D3C9]">
                        @foreach($tickets as $ticket)
                            <tr class="hover:bg-[#FAF9F5]/70 transition-colors"
                                x-show="!search || '{{ strtolower($ticket->ticket_code . ' ' . ($ticket->user->name ?? '') . ' ' . ($ticket->user->email ?? '')) }}'.includes(search.toLowerCase())">
                                <td class="px-6 py-4 font-mono text-xs font-bold text-[#1F1F1D]">
                                    #{{ $ticket->ticket_code }}
                                </td>
                                <td class="px-4 py-4">
                                    <div class="font-bold text-[#1F1F1D] text-xs">{{ $ticket->user->name ?? 'Attendee' }}</div>
                                    <div class="text-[11px] text-[#6F6D68]">{{ $ticket->user->email ?? '—' }}</div>
                                </td>
                                <td class="px-4 py-4 text-xs">
                                    <span class="font-semibold text-[#1F1F1D]">{{ $ticket->ticketType->name ?? 'Standard' }}</span>
                                    <div class="text-[11px] text-[#6F6D68]">K{{ number_format($ticket->ticketType->price ?? 0, 2) }}</div>
                                </td>
                                <td class="px-4 py-4">
                                    @if($ticket->status === 'used')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#F0F5F1] text-[#3F6B4A] text-[10px] font-bold uppercase tracking-wide border border-[#3F6B4A]/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#3F6B4A]"></span>Checked In
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#FAF9F5] text-[#6F6D68] text-[10px] font-bold uppercase tracking-wide border border-[#D9D3C9]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#6F6D68]"></span>Not Checked In
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right text-xs text-[#6F6D68]">
                                    @if($ticket->checkIns->isNotEmpty())
                                        <div class="font-semibold text-[#1F1F1D]">{{ $ticket->checkIns->first()->scanned_at->format('H:i') }} CAT</div>
                                        <div class="text-[11px]">{{ $ticket->checkIns->first()->scanned_at->format('d M Y') }}</div>
                                    @else
                                        <span>—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
</x-layouts.organizer>
