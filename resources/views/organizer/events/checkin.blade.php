<x-layouts.organizer :title="'Check-in — ' . $event->name" :event="$event">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    {{-- Breadcrumb & Title --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-[#6F6D68] mb-1">
                <a href="{{ route('organizer.events.show', $event) }}" class="hover:text-[#1F1F1D]">{{ $event->name }}</a>
                <span>/</span>
                <span class="text-[#1F1F1D]">Check-in Station</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">Gate Check-in Station</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('organizer.events.attendees', $event) }}"
               class="px-3.5 py-2 rounded-lg border border-[#D9D3C9] bg-[#FFFFFF] text-xs font-semibold text-[#1F1F1D] hover:bg-[#F1EBE1] transition-colors">
                View Full Guest List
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
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Attendees
        </a>
        <a href="{{ route('organizer.events.checkin', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-[#1F1F1D] text-[#1F1F1D] font-bold">
            Check-in Station
        </a>
        <a href="{{ route('organizer.events.staff', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Staff &amp; Scanners
        </a>
    </div>

    {{-- Scanner Feedback Messages --}}
    @if(session('scan_success'))
        <div class="mb-6 p-4 rounded-xl bg-[#F0F5F1] border border-[#3F6B4A]/30 text-[#3F6B4A] flex items-center gap-3 animate-fade-in">
            <div class="w-8 h-8 rounded-full bg-[#3F6B4A] text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                </svg>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider">Entry Granted</div>
                <div class="text-sm font-semibold text-[#1F1F1D]">{{ session('scan_success') }}</div>
            </div>
        </div>
    @endif

    @if(session('scan_error'))
        <div class="mb-6 p-4 rounded-xl bg-[#FAF0EF] border border-[#A64A43]/30 text-[#A64A43] flex items-center gap-3 animate-fade-in">
            <div class="w-8 h-8 rounded-full bg-[#A64A43] text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider">Check-in Rejected</div>
                <div class="text-sm font-semibold text-[#1F1F1D]">{{ session('scan_error') }}</div>
            </div>
        </div>
    @endif

    {{-- Gate Scanner Input Box --}}
    <div class="bg-[#1F1F1D] text-[#FAF9F5] rounded-2xl p-6 sm:p-8 mb-8 shadow-sm">
        <div class="max-w-2xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-white/70 text-xs font-semibold mb-3">
                <span class="w-2 h-2 rounded-full bg-[#3F6B4A] animate-ping"></span>
                Gate Terminal Ready
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Scan Ticket Code or Enter ID</h2>
            <p class="text-xs text-white/50 mt-1 mb-6">Type the alphanumeric code printed on the attendee's ticket or scan the QR code.</p>

            <form method="POST" action="{{ route('organizer.events.checkin.scan', $event) }}" class="flex flex-col sm:flex-row gap-3">
                @csrf
                <div class="relative flex-1">
                    <input type="text"
                           name="ticket_code"
                           autofocus
                           required
                           autocomplete="off"
                           placeholder="e.g. TC-9F8A21"
                           class="w-full bg-white text-[#1F1F1D] text-base sm:text-lg font-mono font-bold uppercase tracking-wider px-4 py-3.5 rounded-xl outline-none border-2 border-transparent focus:border-[#E5A93C] shadow-inner placeholder:normal-case placeholder:font-sans placeholder:text-sm placeholder:text-[#6F6D68]"
                           id="ticket-code-input">
                </div>
                <button type="submit"
                        class="px-6 py-3.5 bg-[#FAF9F5] text-[#1F1F1D] font-bold text-sm rounded-xl hover:bg-[#F1EBE1] transition-colors shrink-0 flex items-center justify-center gap-2"
                        id="ticket-submit-btn">
                    <span>Validate &amp; Admit</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    {{-- Stats Row --}}
    @php
        $pct = $totalTickets > 0 ? round(($checkedInCount / $totalTickets) * 100) : 0;
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Checked In</div>
            <div class="text-3xl font-extrabold text-[#3F6B4A] tracking-tight">{{ number_format($checkedInCount) }}</div>
            <div class="w-full bg-[#E5E0D8] rounded-full h-1.5 mt-2 overflow-hidden">
                <div class="bg-[#3F6B4A] h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
            </div>
            <div class="text-[11px] text-[#6F6D68] mt-1">{{ $pct }}% of all issued tickets admitted</div>
        </div>

        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Pending Gate Arrival</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">{{ number_format($totalTickets - $checkedInCount) }}</div>
            <div class="text-xs text-[#6F6D68] mt-1">Expected guests remaining</div>
        </div>

        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Total Valid Tickets</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">{{ number_format($totalTickets) }}</div>
            <div class="text-xs text-[#6F6D68] mt-1">Sold for {{ $event->name }}</div>
        </div>
    </div>

    {{-- Manual Search & One-Click Check-in Table --}}
    <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden" x-data="{ query: '' }">
        <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-xs font-bold text-[#1F1F1D]">Attendee Lookup &amp; Quick Check-in</h3>
                <p class="text-[11px] text-[#6F6D68]">Admit attendees manually if barcode cannot be scanned</p>
            </div>
            <input type="text"
                   x-model="query"
                   placeholder="Filter by name, ticket code or email..."
                   class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-lg px-3 py-1.5 text-xs text-[#1F1F1D] placeholder-[#6F6D68] outline-none focus:border-[#1F1F1D] w-full sm:w-72">
        </div>

        @if($tickets->isEmpty())
            <div class="px-6 py-12 text-center text-xs text-[#6F6D68]">
                No attendees found for this event.
            </div>
        @else
            <div class="overflow-x-auto max-h-[500px]">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="sticky top-0 bg-[#FAF9F5] border-b border-[#D9D3C9]">
                        <tr class="text-[10px] font-bold uppercase tracking-widest text-[#6F6D68]">
                            <th class="px-6 py-3">Code</th>
                            <th class="px-4 py-3">Attendee</th>
                            <th class="px-4 py-3">Tier</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D9D3C9]">
                        @foreach($tickets as $t)
                            <tr class="hover:bg-[#FAF9F5]/70 transition-colors"
                                x-show="!query || '{{ strtolower($t->ticket_code . ' ' . ($t->user->name ?? '') . ' ' . ($t->user->email ?? '')) }}'.includes(query.toLowerCase())">
                                <td class="px-6 py-3.5 font-mono text-xs font-bold text-[#1F1F1D]">
                                    #{{ $t->ticket_code }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-bold text-xs text-[#1F1F1D]">{{ $t->user->name ?? 'Attendee' }}</div>
                                    <div class="text-[11px] text-[#6F6D68]">{{ $t->user->email ?? '—' }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs font-semibold text-[#1F1F1D]">
                                    {{ $t->ticketType->name ?? 'Standard' }}
                                </td>
                                <td class="px-4 py-3.5">
                                    @if($t->status === 'used')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-[#F0F5F1] text-[#3F6B4A] text-[10px] font-bold">
                                            Admitted
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-[#FAF9F5] text-[#6F6D68] text-[10px] font-bold border border-[#D9D3C9]">
                                            Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    @if($t->status === 'used')
                                        <span class="text-xs text-[#6F6D68]">Admitted</span>
                                    @else
                                        <form method="POST" action="{{ route('organizer.events.checkin.scan', $event) }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="ticket_code" value="{{ $t->ticket_code }}">
                                            <button type="submit"
                                                    class="px-3 py-1 bg-[#1F1F1D] text-[#FAF9F5] text-xs font-bold rounded-md hover:bg-[#3A3A38] transition-colors">
                                                Admit Now
                                            </button>
                                        </form>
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
