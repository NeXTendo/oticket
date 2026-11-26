<x-layouts.organizer :title="$event->name" :event="$event">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2.5 mb-1.5 flex-wrap">
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">{{ $event->category_label }}</span>
                <span class="text-[#D9D3C9]">•</span>
                @if($event->status === 'published')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#F0F5F1] text-[#3F6B4A] text-[10px] font-bold uppercase tracking-wide border border-[#3F6B4A]/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#3F6B4A] animate-pulse"></span>Live
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#FAF9F5] text-[#6F6D68] text-[10px] font-bold uppercase tracking-wide border border-[#D9D3C9]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#6F6D68]"></span>Draft
                    </span>
                @endif
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">{{ $event->name }}</h1>
            <p class="text-xs text-[#6F6D68] mt-1">
                {{ $event->starts_at->format('l, d F Y · H:i') }} CAT · {{ $event->venue_name }}
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0 flex-wrap">
            <a href="{{ route('events.show', ['event' => $event->slug, 'preview' => 1]) }}"
               target="_blank"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-[#D9D3C9] bg-[#FFFFFF] text-xs font-semibold text-[#6F6D68] hover:text-[#1F1F1D] hover:bg-[#F1EBE1] transition-colors"
               id="organizer-preview-btn">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                </svg>
                <span>Public Preview</span>
            </a>
            <a href="{{ route('organizer.events.edit', $event) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-[#D9D3C9] bg-[#FFFFFF] text-xs font-semibold text-[#1F1F1D] hover:bg-[#F1EBE1] transition-colors"
               id="organizer-edit-btn">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                </svg>
                <span>Edit Event</span>
            </a>
        </div>
    </div>

    {{-- Event Navigation Tabs --}}
    <div class="flex items-center gap-2 border-b border-[#D9D3C9] mb-8 overflow-x-auto text-xs font-semibold pb-px">
        <a href="{{ route('organizer.events.show', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-[#1F1F1D] text-[#1F1F1D] font-bold">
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
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Check-in Station
        </a>
        <a href="{{ route('organizer.events.staff', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Staff &amp; Scanners
        </a>
    </div>

    {{-- Key Metrics Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Gross Revenue</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">K{{ number_format($totalRevenue, 0) }}</div>
            <div class="text-xs text-[#6F6D68] mt-1">ZMW total collected</div>
        </div>

        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Tickets Sold</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">{{ number_format($totalSold) }} <span class="text-sm font-semibold text-[#6F6D68]">/ {{ number_format($totalCap) }}</span></div>
            <div class="w-full bg-[#E5E0D8] rounded-full h-1.5 mt-2 overflow-hidden">
                <div class="bg-[#1F1F1D] h-1.5 rounded-full" style="width: {{ min(100, $fillPct) }}%"></div>
            </div>
        </div>

        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Capacity Filled</div>
            <div class="text-2xl sm:text-3xl font-extrabold tracking-tight {{ $fillPct >= 90 ? 'text-[#3F6B4A]' : ($fillPct >= 50 ? 'text-[#9A7235]' : 'text-[#1F1F1D]') }}">
                {{ $fillPct }}%
            </div>
            <div class="text-xs text-[#6F6D68] mt-1">{{ number_format($totalCap - $totalSold) }} tickets remaining</div>
        </div>

        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Timeline</div>
            <div class="text-2xl sm:text-3xl font-extrabold tracking-tight {{ $daysAway < 0 ? 'text-[#6F6D68]' : 'text-[#1F1F1D]' }}">
                {{ $daysAway < 0 ? 'Ended' : ($daysAway === 0 ? 'Today' : $daysAway . 'd away') }}
            </div>
            <div class="text-xs text-[#6F6D68] mt-1">{{ $daysAway < 0 ? 'Event concluded' : 'Starts ' . $event->starts_at->format('M d') }}</div>
        </div>
    </div>

    {{-- Main 2-column layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Left 2 cols: Ticket Tiers & Event Summary --}}
        <div class="lg:col-span-2 space-y-8">

            {{-- Ticket Types breakdown --}}
            <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5] flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-[#1F1F1D]">Ticket Tiers &amp; Capacity</h2>
                        <div class="text-xs text-[#6F6D68]">Performance by ticket type</div>
                    </div>
                    <span class="text-xs font-semibold text-[#6F6D68]">{{ $event->ticketTypes->count() }} tiers</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-[#D9D3C9] bg-[#FAF9F5]/50 text-[10px] font-bold uppercase tracking-widest text-[#6F6D68]">
                                <th class="px-5 py-3">Tier Name</th>
                                <th class="px-4 py-3">Price</th>
                                <th class="px-4 py-3">Sold / Cap</th>
                                <th class="px-4 py-3">Revenue</th>
                                <th class="px-5 py-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#D9D3C9]">
                            @forelse($event->ticketTypes as $tt)
                                @php
                                    $pct = $tt->quantity_total > 0 ? round(($tt->quantity_sold / $tt->quantity_total) * 100) : 0;
                                    $tierRev = $tt->price * $tt->quantity_sold;
                                @endphp
                                <tr class="hover:bg-[#FAF9F5]/70 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-[#1F1F1D] text-xs">{{ $tt->name }}</div>
                                        @if($tt->description)
                                            <div class="text-[11px] text-[#6F6D68] truncate max-w-[200px]">{{ $tt->description }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 font-mono text-xs font-semibold text-[#1F1F1D]">
                                        {{ $tt->isFree() ? 'Free' : 'K'.number_format($tt->price, 2) }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="text-xs font-bold text-[#1F1F1D]">{{ $tt->quantity_sold }} / {{ $tt->quantity_total }}</div>
                                        <div class="w-20 bg-[#E5E0D8] rounded-full h-1 mt-1 overflow-hidden">
                                            <div class="bg-[#1F1F1D] h-1 rounded-full" style="width: {{ min(100, $pct) }}%"></div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 font-mono text-xs font-semibold text-[#1F1F1D]">
                                        K{{ number_format($tierRev, 0) }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        @if($tt->isSoldOut())
                                            <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-[#FAF0EF] text-[#A64A43]">Sold Out</span>
                                        @else
                                            <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-[#F0F5F1] text-[#3F6B4A]">Available</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-xs text-[#6F6D68]">No ticket tiers created.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Description & Details preview --}}
            <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-6">
                <h3 class="text-sm font-bold text-[#1F1F1D] mb-3">Event Description</h3>
                <div class="prose prose-sm text-xs text-[#6F6D68] leading-relaxed max-w-none whitespace-pre-line">
                    {{ $event->description }}
                </div>
            </div>

        </div>

        {{-- Right col: Event Details & Fast Links --}}
        <div class="space-y-6">

            {{-- Cover Image --}}
            @if($event->cover_image_path)
                <div class="rounded-xl overflow-hidden border border-[#D9D3C9] bg-[#FAF9F5] aspect-[16/9]">
                    <img src="{{ $event->cover_image_path }}" alt="{{ $event->name }}" class="w-full h-full object-cover">
                </div>
            @endif

            {{-- Quick action links --}}
            <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5 space-y-3">
                <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-2">Event Operations</div>

                <a href="{{ route('organizer.events.checkin', $event) }}"
                   class="flex items-center justify-between p-3 rounded-lg border border-[#D9D3C9] hover:bg-[#F1EBE1] transition-colors text-xs font-bold text-[#1F1F1D]"
                   id="quick-checkin-link">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#1F1F1D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
                        </svg>
                        <span>Check-in Attendees</span>
                    </div>
                    <span class="text-[#6F6D68]">→</span>
                </a>

                <a href="{{ route('organizer.events.attendees', $event) }}"
                   class="flex items-center justify-between p-3 rounded-lg border border-[#D9D3C9] hover:bg-[#F1EBE1] transition-colors text-xs font-bold text-[#1F1F1D]"
                   id="quick-attendees-link">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#1F1F1D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                        </svg>
                        <span>Guest List &amp; Attendees</span>
                    </div>
                    <span class="text-[#6F6D68]">→</span>
                </a>

                <a href="{{ route('organizer.events.orders', $event) }}"
                   class="flex items-center justify-between p-3 rounded-lg border border-[#D9D3C9] hover:bg-[#F1EBE1] transition-colors text-xs font-bold text-[#1F1F1D]"
                   id="quick-orders-link">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#1F1F1D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/>
                        </svg>
                        <span>View Orders ({{ $event->orders->count() }})</span>
                    </div>
                    <span class="text-[#6F6D68]">→</span>
                </a>
            </div>

            {{-- Event Schedule Info --}}
            <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
                <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-3">Event Logistics</div>
                <dl class="space-y-3 text-xs">
                    <div class="flex justify-between">
                        <dt class="text-[#6F6D68]">Venue</dt>
                        <dd class="font-bold text-[#1F1F1D] text-right">{{ $event->venue_name }}</dd>
                    </div>
                    @if($event->venue_address)
                        <div class="flex justify-between">
                            <dt class="text-[#6F6D68]">Address</dt>
                            <dd class="font-medium text-[#1F1F1D] text-right max-w-[180px] truncate">{{ $event->venue_address }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <dt class="text-[#6F6D68]">Date</dt>
                        <dd class="font-bold text-[#1F1F1D] text-right">{{ $event->starts_at->format('d M Y') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-[#6F6D68]">Time</dt>
                        <dd class="font-bold text-[#1F1F1D] text-right">{{ $event->starts_at->format('H:i') }} CAT</dd>
                    </div>
                    @if($event->ends_at)
                        <div class="flex justify-between">
                            <dt class="text-[#6F6D68]">End</dt>
                            <dd class="font-bold text-[#1F1F1D] text-right">{{ $event->ends_at->format('d M Y, H:i') }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

        </div>

    </div>

</div>
</x-layouts.organizer>
