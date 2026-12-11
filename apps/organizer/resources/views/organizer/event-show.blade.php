@extends('layouts.organizer', ['title' => 'Event overview'])

@section('content')
    @php
        $tiers = $event['ticket_types'] ?? [];
        $capacity = array_sum(array_column($tiers, 'quantity_total'));
        $sold = array_sum(array_column($tiers, 'quantity_sold'));
    @endphp

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('events.index') }}" class="text-xs font-bold text-[#6F6D68] underline decoration-[#C7A574] underline-offset-4">All events</a>
                @if (!empty($event['series']))
                    <a href="{{ route('series.show', $event['series']['slug']) }}" class="rounded-full border border-[#D9D3C9] bg-[#FAF9F5] px-3 py-1 text-[11px] font-bold text-[#493126] hover:bg-[#F1EBE1]">
                        Series: {{ $event['series']['title'] }}
                    </a>
                @endif
            </div>
            <p class="ot-eyebrow mt-4">{{ ucfirst($event['category']) }} · {{ $event['status'] }}</p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight">{{ $event['name'] }}</h2>
            <p class="mt-2 text-sm text-[#6F6D68]">{{ $event['venue_name'] }} · {{ \Illuminate\Support\Carbon::parse($event['starts_at'])->format('D, d M Y · H:i') }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('events.attendees', $event['slug']) }}" class="ot-button-secondary">Attendees</a>
            <a href="{{ route('events.check-in', $event['slug']) }}" class="ot-button-secondary">Check-in station</a>
            <a href="{{ route('events.edit', $event['slug']) }}" class="ot-button-primary">Edit event</a>
        </div>
    </div>

    @if (!empty($event['cover_image_path']))
        <div class="mb-5 aspect-[16/5] overflow-hidden rounded-2xl border border-[#D9D3C9] bg-[#F1EBE1]">
            <img src="{{ $event['cover_image_path'] }}" alt="" class="h-full w-full object-cover">
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ([
            ['Orders', number_format($ordersCount)],
            ['Tickets sold', number_format($sold)],
            ['Tickets available', number_format(array_sum(array_column($tiers, 'available_quantity')))],
            ['Checked in', number_format($checkedIn)],
            ['Gross sales', 'K'.number_format($ticketSalesZmw, 2)],
        ] as [$label, $value])
            <article class="ot-card p-5">
                <p class="ot-eyebrow">{{ $label }}</p>
                <p class="mt-3 text-xl font-extrabold">{{ $value }}</p>
            </article>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-[minmax(0,1.3fr)_minmax(18rem,0.7fr)]">
        <section class="ot-card overflow-hidden">
            <div class="border-b border-[#D9D3C9] px-5 py-4 sm:px-6">
                <p class="ot-eyebrow">Inventory</p>
                <h3 class="mt-1 text-base font-extrabold">Ticket tiers and passes</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[620px] text-left text-xs">
                    <thead class="bg-[#FAF9F5] text-[9px] font-extrabold uppercase tracking-wider text-[#6F6D68]">
                        <tr><th class="px-5 py-3">Tier</th><th class="px-5 py-3">Price</th><th class="px-5 py-3">Sold</th><th class="px-5 py-3">Reserved</th><th class="px-5 py-3">Left</th><th class="px-5 py-3">Sales window</th></tr>
                    </thead>
                    <tbody class="divide-y divide-[#D9D3C9]">
                        @forelse ($tiers as $tier)
                            @php
                                $remaining = $tier['available_quantity'] ?? max(0, $tier['quantity_total'] - $tier['quantity_sold'] - $tier['quantity_reserved']);
                                $reserved = max(0, $tier['quantity_total'] - $tier['quantity_sold'] - $remaining);
                                $saleEnded = !empty($tier['sales_end_at']) && \Illuminate\Support\Carbon::parse($tier['sales_end_at'])->isPast();
                                $isPresale = \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($tier['name']), ['presale', 'pre-sale', 'early bird', 'early-bird']);
                                $saleStartsLater = !empty($tier['sales_start_at']) && \Illuminate\Support\Carbon::parse($tier['sales_start_at'])->isFuture();
                            @endphp
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-bold">{{ $tier['name'] }}</p>
                                    <p class="mt-1 text-[10px] text-[#6F6D68]">{{ $tier['is_active'] ? 'Active' : 'Paused' }}</p>
                                </td>
                                <td class="px-5 py-4 font-bold">K{{ number_format($tier['price'], 2) }}</td>
                                <td class="px-5 py-4">{{ number_format($tier['quantity_sold']) }}</td>
                                <td class="px-5 py-4">{{ number_format($reserved) }}</td>
                                <td class="px-5 py-4 font-bold">{{ number_format($remaining) }}</td>
                                <td class="px-5 py-4">
                                    @if ($saleEnded)
                                        <span class="font-bold {{ $isPresale ? 'text-[#A64A43]' : 'text-[#6F6D68]' }}">{{ $isPresale ? 'Early bird over' : 'Sales closed' }}</span>
                                    @elseif ($saleStartsLater)
                                        <span class="text-[#6F6D68]">Starts {{ \Illuminate\Support\Carbon::parse($tier['sales_start_at'])->format('d M, H:i') }}</span>
                                    @else
                                        <span class="text-[#3F6B4A]">Open</span>
                                        @if (!empty($tier['sales_end_at']))
                                            <span class="mt-1 block text-[10px] text-[#6F6D68]">Closes {{ \Illuminate\Support\Carbon::parse($tier['sales_end_at'])->format('d M, H:i') }}</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-[#6F6D68]">No ticket tiers configured.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="space-y-5">
            <section class="ot-card p-5 sm:p-6">
                <p class="ot-eyebrow">Event details</p>
                <p class="mt-3 whitespace-pre-line text-xs leading-6 text-[#4C4B47]">{{ $event['description'] }}</p>
                @if (!empty($event['venue_address']))
                    <p class="mt-4 border-t border-[#D9D3C9] pt-4 text-xs text-[#6F6D68]">{{ $event['venue_address'] }}</p>
                @endif
            </section>
            <section class="ot-card p-5 sm:p-6">
                <p class="ot-eyebrow">Quick actions</p>
                <div class="mt-4 grid gap-2">
                    <a href="{{ route('events.attendees', $event['slug']) }}" class="ot-button-secondary justify-start">View attendee list</a>
                    <a href="{{ route('events.check-in', $event['slug']) }}" class="ot-button-secondary justify-start">Open check-in station</a>
                    <a href="{{ route('orders.index', ['event_id' => $event['id']]) }}" class="ot-button-secondary justify-start">Review event orders</a>
                </div>
            </section>
        </aside>
    </div>
@endsection
