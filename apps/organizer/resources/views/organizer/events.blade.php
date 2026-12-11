@extends('layouts.organizer', ['title' => 'Your events'])

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="ot-eyebrow">Manage your event portfolio</p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight">Your events</h2>
        </div>
        <a href="{{ route('events.create') }}" class="ot-button-primary">+ Create an event</a>
    </div>

    @if (count($events))
        <div class="grid gap-5 xl:grid-cols-2">
            @foreach ($events as $event)
                @php
                    $tiers = $event['ticket_types'] ?? [];
                    $sold = array_sum(array_column($tiers, 'quantity_sold'));
                    $capacity = array_sum(array_column($tiers, 'quantity_total'));
                    $remaining = array_sum(array_column($tiers, 'available_quantity'));
                @endphp
                <article class="ot-card overflow-hidden">
                    <a href="{{ route('events.show', $event['slug']) }}" class="group block">
                        <div class="relative aspect-[16/7] overflow-hidden bg-[#F1EBE1]">
                            @if (!empty($event['cover_image_path']))
                                <img src="{{ $event['cover_image_path'] }}" alt="" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.015]">
                            @else
                                <div class="flex h-full items-center justify-center bg-gradient-to-br from-[#E4D8C8] to-[#F5F3EF]">
                                    <span class="text-4xl font-extrabold tracking-tight text-[#1F1F1D]/15">OTICKET</span>
                                </div>
                            @endif
                            <span class="absolute left-4 top-4 rounded-full border border-white/60 bg-[#FAF9F5]/95 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wide {{ $event['status'] === 'published' ? 'text-[#3F6B4A]' : 'text-[#6F6D68]' }}">
                                {{ $event['status'] }}
                            </span>
                        </div>
                    </a>
                    <div class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="ot-eyebrow">{{ ucfirst($event['category']) }} · {{ \Illuminate\Support\Carbon::parse($event['starts_at'])->format('D, d M Y · H:i') }}</p>
                                <h3 class="mt-2 text-lg font-extrabold tracking-tight">{{ $event['name'] }}</h3>
                                @if (!empty($event['series']))
                                    <p class="mt-1 text-[11px] font-bold text-[#8B6242]">Series: {{ $event['series']['title'] }}</p>
                                @endif
                                <p class="mt-1 text-xs text-[#6F6D68]">{{ $event['venue_name'] }}</p>
                            </div>
                            <a href="{{ route('events.show', $event['slug']) }}" class="ot-button-secondary">View event</a>
                        </div>

                        <div class="mt-5 grid grid-cols-3 divide-x divide-[#D9D3C9] rounded-xl border border-[#D9D3C9] bg-[#FAF9F5] py-3 text-center">
                            <div><p class="text-lg font-extrabold">{{ number_format($event['orders_count']) }}</p><p class="mt-1 text-[9px] font-bold uppercase tracking-wider text-[#6F6D68]">Orders</p></div>
                            <div><p class="text-lg font-extrabold">{{ number_format($sold) }}</p><p class="mt-1 text-[9px] font-bold uppercase tracking-wider text-[#6F6D68]">Sold</p></div>
                            <div><p class="text-lg font-extrabold">{{ number_format($remaining) }}</p><p class="mt-1 text-[9px] font-bold uppercase tracking-wider text-[#6F6D68]">Available</p></div>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            @forelse ($tiers as $tier)
                                @php
                                    $presaleOver = !empty($tier['sales_end_at'])
                                        && \Illuminate\Support\Carbon::parse($tier['sales_end_at'])->isPast()
                                        && \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($tier['name']), ['presale', 'pre-sale', 'early bird', 'early-bird']);
                                    $saleEnded = !empty($tier['sales_end_at']) && \Illuminate\Support\Carbon::parse($tier['sales_end_at'])->isPast();
                                @endphp
                                <span class="rounded-full border border-[#D9D3C9] bg-white px-3 py-1.5 text-[10px] font-bold text-[#4C4B47]">
                                    {{ $tier['name'] }} · K{{ number_format($tier['price'], 2) }}
                                    @if ($presaleOver)
                                        <span class="ml-1 text-[#A64A43]">Early bird over</span>
                                    @elseif ($saleEnded)
                                        <span class="ml-1 text-[#6F6D68]">Sales closed</span>
                                    @endif
                                </span>
                            @empty
                                <span class="text-xs text-[#6F6D68]">No ticket tiers have been added.</span>
                            @endforelse
                        </div>

                        <div class="mt-5 flex flex-wrap gap-2 border-t border-[#D9D3C9] pt-4">
                            <a href="{{ route('events.edit', $event['slug']) }}" class="ot-button-secondary">Edit event</a>
                            <a href="{{ route('events.attendees', $event['slug']) }}" class="ot-button-secondary">Attendees</a>
                            <a href="{{ route('events.check-in', $event['slug']) }}" class="ot-button-secondary">Check-in</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-5 flex items-center justify-between">
            @if (($pagination['current_page'] ?? 1) > 1)
                <a href="{{ route('events.index', ['page' => $pagination['current_page'] - 1]) }}" class="ot-button-secondary">Previous</a>
            @else
                <span></span>
            @endif
            <span class="text-[10px] font-bold text-[#6F6D68]">Page {{ $pagination['current_page'] ?? 1 }} of {{ $pagination['last_page'] ?? 1 }}</span>
            @if (($pagination['current_page'] ?? 1) < ($pagination['last_page'] ?? 1))
                <a href="{{ route('events.index', ['page' => $pagination['current_page'] + 1]) }}" class="ot-button-secondary">Next</a>
            @else
                <span></span>
            @endif
        </div>
    @else
        <section class="ot-card px-6 py-16 text-center">
            <p class="ot-eyebrow">Your next event starts here</p>
            <h2 class="mt-3 text-xl font-extrabold">No events yet</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#6F6D68]">Create your first event, add ticket tiers, and publish it when you are ready for sales.</p>
            <a href="{{ route('events.create') }}" class="ot-button-primary mt-6">Create your first event</a>
        </section>
    @endif
@endsection
