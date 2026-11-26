<x-layouts.organizer title="Dashboard">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-10">
        <div class="flex items-center gap-4">
            {{-- Organizer avatar / logo --}}
            <div class="w-14 h-14 rounded-xl border border-[#D9D3C9] bg-[#FAF9F5] overflow-hidden shrink-0 flex items-center justify-center">
                @if($organizer->logo_path)
                    <img src="{{ $organizer->logo_path }}" class="w-full h-full object-cover" alt="{{ $organizer->name }}">
                @else
                    <div class="w-full h-full bg-[#1F1F1D] flex items-center justify-center text-[#FAF9F5] text-xl font-extrabold">
                        {{ substr($organizer->name, 0, 1) }}
                    </div>
                @endif
            </div>
            <div>
                <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-0.5">Organizer Dashboard</div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">{{ $organizer->name }}</h1>
                <div class="flex items-center gap-2 mt-1">
                    <span class="w-1.5 h-1.5 rounded-full {{ $organizer->status === 'active' ? 'bg-[#3F6B4A]' : 'bg-[#6F6D68]' }}"></span>
                    <span class="text-xs font-semibold text-[#6F6D68] capitalize">{{ $organizer->status }} · {{ ucfirst($organizer->tier ?? 'standard') }} tier</span>
                </div>
            </div>
        </div>
        <a href="{{ route('organizer.events.create') }}"
           class="btn-primary shrink-0"
           id="dashboard-create-event">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Create Event
        </a>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="bg-[#F0F5F1] border border-[#3F6B4A]/30 rounded-lg p-4 mb-8 text-[#3F6B4A] text-sm font-semibold flex items-center gap-3">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-2">Total Events</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">{{ $events->count() }}</div>
        </div>
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-2">Published</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">{{ $events->where('status', 'published')->count() }}</div>
        </div>
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-2">Tickets Sold</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">{{ number_format($totalTicketsSold) }}</div>
        </div>
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-2">Revenue (ZMW)</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">K{{ number_format($totalRevenue, 0) }}</div>
        </div>
    </div>

    {{-- Events Section --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">Your Events</div>
            @if($events->count() > 0)
                <a href="{{ route('organizer.events.create') }}" class="text-xs font-semibold text-[#1F1F1D] hover:text-[#6F6D68] transition-colors" id="dashboard-new-event-link">
                    + New Event
                </a>
            @endif
        </div>

        @if($events->isEmpty())
            {{-- Empty state --}}
            <div class="bg-[#FFFFFF] border border-[#D9D3C9] border-dashed rounded-2xl p-12 text-center">
                <div class="w-12 h-12 rounded-xl bg-[#F1EBE1] flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-[#6F6D68]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#1F1F1D] mb-2 tracking-tight">No events yet</h3>
                <p class="text-sm text-[#6F6D68] mb-6 max-w-xs mx-auto">Create your first event and start selling tickets on OTicket.</p>
                <a href="{{ route('organizer.events.create') }}" class="btn-primary" id="dashboard-empty-create">
                    Create Your First Event
                </a>
            </div>
        @else
            <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-[#D9D3C9]">
                            <th class="px-5 py-3.5 text-left text-[10px] font-bold uppercase tracking-widest text-[#6F6D68]">Event</th>
                            <th class="px-5 py-3.5 text-left text-[10px] font-bold uppercase tracking-widest text-[#6F6D68] hidden sm:table-cell">Date</th>
                            <th class="px-5 py-3.5 text-left text-[10px] font-bold uppercase tracking-widest text-[#6F6D68] hidden md:table-cell">Tickets Sold</th>
                            <th class="px-5 py-3.5 text-left text-[10px] font-bold uppercase tracking-widest text-[#6F6D68] hidden lg:table-cell">Revenue</th>
                            <th class="px-5 py-3.5 text-left text-[10px] font-bold uppercase tracking-widest text-[#6F6D68]">Status</th>
                            <th class="px-5 py-3.5 text-right text-[10px] font-bold uppercase tracking-widest text-[#6F6D68]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D9D3C9]">
                        @foreach($events as $event)
                            @php
                                $sold = $event->ticketTypes->sum('quantity_sold');
                                $total = $event->ticketTypes->sum('quantity_total');
                                $revenue = $event->ticketTypes->sum(fn($tt) => $tt->price * $tt->quantity_sold);
                            @endphp
                            <tr class="hover:bg-[#FAF9F5] transition-colors" id="event-row-{{ $event->id }}">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg overflow-hidden bg-[#F1EBE1] shrink-0">
                                            @if($event->cover_image_path)
                                                <img src="{{ $event->cover_image_path }}" class="w-full h-full object-cover" alt="{{ $event->name }}">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-[#6F6D68]">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-[#1F1F1D] leading-snug">{{ $event->name }}</div>
                                            <div class="text-xs text-[#6F6D68] mt-0.5">{{ $event->venue_name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-sm text-[#6F6D68] hidden sm:table-cell whitespace-nowrap">
                                    {{ $event->starts_at->format('d M Y') }}
                                </td>
                                <td class="px-5 py-4 text-sm text-[#1F1F1D] font-semibold hidden md:table-cell">
                                    {{ number_format($sold) }} / {{ number_format($total) }}
                                </td>
                                <td class="px-5 py-4 text-sm text-[#1F1F1D] font-semibold hidden lg:table-cell">
                                    K{{ number_format($revenue, 0) }}
                                </td>
                                <td class="px-5 py-4">
                                    @if($event->status === 'published')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#F0F5F1] text-[#3F6B4A] text-[10px] font-bold uppercase tracking-wide border border-[#3F6B4A]/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#3F6B4A]"></span>Live
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#FAF9F5] text-[#6F6D68] text-[10px] font-bold uppercase tracking-wide border border-[#D9D3C9]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#6F6D68]"></span>Draft
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('organizer.events.show', $event) }}"
                                           class="text-xs font-semibold text-[#6F6D68] hover:text-[#1F1F1D] transition-colors"
                                           id="event-view-{{ $event->id }}">
                                            Manage
                                        </a>
                                        <a href="{{ route('organizer.events.edit', $event) }}"
                                           class="text-xs font-semibold text-[#1F1F1D] hover:text-[#6F6D68] transition-colors"
                                           id="event-edit-{{ $event->id }}">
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
