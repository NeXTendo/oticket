<x-layouts.organizer title="All Events">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">Events Management</h1>
            <p class="text-xs text-[#6F6D68] mt-1">
                Manage, edit, monitor sales, and check in attendees for all your events.
            </p>
        </div>
        <a href="{{ route('organizer.events.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#1F1F1D] text-[#FAF9F5] text-xs font-bold hover:bg-[#3A3A38] transition-colors shrink-0"
           id="events-create-btn">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Create New Event
        </a>
    </div>

    {{-- Events List Table --}}
    <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5] flex items-center justify-between">
            <div class="text-xs font-bold text-[#1F1F1D]">All Events ({{ $events->count() }})</div>
            <div class="flex items-center gap-4 text-xs text-[#6F6D68]">
                <span>{{ $events->where('status', 'published')->count() }} Live</span>
                <span>•</span>
                <span>{{ $events->where('status', 'draft')->count() }} Drafts</span>
            </div>
        </div>

        @if($events->isEmpty())
            <div class="px-6 py-16 text-center">
                <div class="w-12 h-12 rounded-full bg-[#F1EBE1] flex items-center justify-center mx-auto mb-4 text-[#6F6D68]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5"/>
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-[#1F1F1D]">No events created yet</h3>
                <p class="text-xs text-[#6F6D68] mt-1 max-w-sm mx-auto">
                    Publish your first experience to start selling tickets via Mobile Money.
                </p>
                <a href="{{ route('organizer.events.create') }}"
                   class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-lg bg-[#1F1F1D] text-[#FAF9F5] text-xs font-bold hover:bg-[#3A3A38] transition-colors">
                    Create Your First Event
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#D9D3C9] bg-[#FAF9F5]/50 text-[10px] font-bold uppercase tracking-widest text-[#6F6D68]">
                            <th class="px-6 py-3.5">Event</th>
                            <th class="px-4 py-3.5">Date &amp; Venue</th>
                            <th class="px-4 py-3.5">Tickets Sold</th>
                            <th class="px-4 py-3.5">Gross Revenue</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D9D3C9]">
                        @foreach($events as $event)
                            @php
                                $sold = $event->ticketTypes->sum('quantity_sold');
                                $cap  = $event->ticketTypes->sum('quantity_total');
                                $pct  = $cap > 0 ? round(($sold / $cap) * 100) : 0;
                                $rev  = $event->ticketTypes->sum(fn ($tt) => $tt->price * $tt->quantity_sold);
                            @endphp
                            <tr class="hover:bg-[#FAF9F5]/70 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-lg border border-[#D9D3C9] bg-[#FAF9F5] overflow-hidden shrink-0">
                                            @if($event->cover_image_path)
                                                <img src="{{ $event->cover_image_path }}" class="w-full h-full object-cover" alt="{{ $event->name }}">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-xs font-bold text-[#6F6D68] bg-[#F1EBE1]">
                                                    OT
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('organizer.events.show', $event) }}"
                                               class="font-bold text-[#1F1F1D] text-sm hover:underline block truncate max-w-xs">
                                                {{ $event->name }}
                                            </a>
                                            <div class="text-[11px] text-[#6F6D68] mt-0.5">{{ $event->category_label }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-4">
                                    <div class="text-xs font-semibold text-[#1F1F1D]">{{ $event->starts_at->format('d M Y, H:i') }}</div>
                                    <div class="text-[11px] text-[#6F6D68] truncate max-w-[160px]">{{ $event->venue_name }}</div>
                                </td>

                                <td class="px-4 py-4">
                                    <div class="text-xs font-bold text-[#1F1F1D]">{{ number_format($sold) }} / {{ number_format($cap) }}</div>
                                    <div class="w-24 bg-[#E5E0D8] rounded-full h-1.5 mt-1.5 overflow-hidden">
                                        <div class="bg-[#1F1F1D] h-1.5 rounded-full" style="width: {{ min(100, $pct) }}%"></div>
                                    </div>
                                    <div class="text-[10px] text-[#6F6D68] mt-0.5">{{ $pct }}% sold</div>
                                </td>

                                <td class="px-4 py-4 font-mono text-xs font-bold text-[#1F1F1D]">
                                    K{{ number_format($rev, 0) }}
                                </td>

                                <td class="px-4 py-4">
                                    @if($event->status === 'published')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#F0F5F1] text-[#3F6B4A] text-[10px] font-bold uppercase tracking-wide border border-[#3F6B4A]/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#3F6B4A] animate-pulse"></span>Live
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#FAF9F5] text-[#6F6D68] text-[10px] font-bold uppercase tracking-wide border border-[#D9D3C9]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#6F6D68]"></span>Draft
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2 text-xs">
                                        <a href="{{ route('organizer.events.show', $event) }}"
                                           class="px-2.5 py-1.5 rounded border border-[#D9D3C9] bg-[#FFFFFF] hover:bg-[#F1EBE1] text-[#1F1F1D] font-bold transition-colors">
                                            Manage
                                        </a>
                                        <a href="{{ route('organizer.events.checkin', $event) }}"
                                           class="px-2.5 py-1.5 rounded border border-[#D9D3C9] bg-[#FAF9F5] hover:bg-[#F1EBE1] text-[#6F6D68] hover:text-[#1F1F1D] font-semibold transition-colors hidden sm:inline-block">
                                            Check-in
                                        </a>
                                        <a href="{{ route('organizer.events.edit', $event) }}"
                                           class="px-2.5 py-1.5 rounded border border-[#D9D3C9] bg-[#FAF9F5] hover:bg-[#F1EBE1] text-[#6F6D68] hover:text-[#1F1F1D] font-semibold transition-colors">
                                            Edit
                                        </a>
                                    </div>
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
