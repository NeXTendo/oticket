<x-layouts.organizer title="All Attendees">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">Global Attendees Directory</h1>
            <p class="text-xs text-[#6F6D68] mt-1">
                All ticket holders across your events catalog.
            </p>
        </div>
    </div>

    {{-- Attendees Table --}}
    <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden" x-data="{ query: '' }">
        <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="text-xs font-bold text-[#1F1F1D]">Issued Tickets ({{ $tickets->count() }})</div>
            <input type="text"
                   x-model="query"
                   placeholder="Search by code, event, name, email..."
                   class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-lg px-3 py-1.5 text-xs text-[#1F1F1D] placeholder-[#6F6D68] outline-none focus:border-[#1F1F1D] w-full sm:w-80">
        </div>

        @if($tickets->isEmpty())
            <div class="px-6 py-16 text-center text-xs text-[#6F6D68]">
                No attendees found across your events.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#D9D3C9] bg-[#FAF9F5]/50 text-[10px] font-bold uppercase tracking-widest text-[#6F6D68]">
                            <th class="px-6 py-3.5">Ticket Code</th>
                            <th class="px-4 py-3.5">Attendee</th>
                            <th class="px-4 py-3.5">Event</th>
                            <th class="px-4 py-3.5">Tier</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Date Issued</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D9D3C9]">
                        @foreach($tickets as $ticket)
                            <tr class="hover:bg-[#FAF9F5]/70 transition-colors"
                                x-show="!query || '{{ strtolower($ticket->ticket_code . ' ' . ($ticket->event->name ?? '') . ' ' . ($ticket->user->name ?? '') . ' ' . ($ticket->user->email ?? '')) }}'.includes(query.toLowerCase())">
                                <td class="px-6 py-4 font-mono text-xs font-bold text-[#1F1F1D]">
                                    #{{ $ticket->ticket_code }}
                                </td>
                                <td class="px-4 py-4">
                                    <div class="text-xs font-bold text-[#1F1F1D]">{{ $ticket->user->name ?? 'Attendee' }}</div>
                                    <div class="text-[11px] text-[#6F6D68]">{{ $ticket->user->email ?? '—' }}</div>
                                </td>
                                <td class="px-4 py-4">
                                    @if($ticket->event)
                                        <a href="{{ route('organizer.events.show', $ticket->event) }}" class="text-xs font-semibold text-[#1F1F1D] hover:underline block truncate max-w-xs">
                                            {{ $ticket->event->name }}
                                        </a>
                                    @else
                                        <span class="text-xs text-[#6F6D68]">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-xs font-medium text-[#1F1F1D]">
                                    {{ $ticket->ticketType->name ?? 'Standard' }}
                                </td>
                                <td class="px-4 py-4">
                                    @if($ticket->status === 'used')
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#F0F5F1] text-[#3F6B4A]">Checked In</span>
                                    @else
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#FAF9F5] text-[#6F6D68] border border-[#D9D3C9]">Valid</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right text-xs text-[#6F6D68]">
                                    {{ $ticket->created_at->format('d M Y') }}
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
