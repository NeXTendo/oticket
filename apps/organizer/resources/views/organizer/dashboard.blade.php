@extends('layouts.organizer', ['title' => 'Workspace overview'])

@section('content')
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="ot-eyebrow">Good to see you, {{ session('api_user.name', 'Organizer') }}</p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight">Your events, at a glance.</h2>
            <p class="mt-2 text-sm text-[#6F6D68]">A live view of sales, ticket activity, and upcoming events.</p>
        </div>
        <a href="{{ route('events.create') }}" class="ot-button-primary">+ Create an event</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Active portfolio', number_format($metrics['events']), number_format($metrics['upcoming_events']).' upcoming events'],
            ['Tickets issued', number_format($metrics['tickets_sold']), number_format($metrics['checked_in']).' checked in'],
            ['Gross ticket sales', 'K'.number_format($metrics['ticket_sales_zmw'], 2), 'K'.number_format($metrics['sales_this_month_zmw'], 2).' this month'],
            ['Paid orders', number_format($metrics['paid_orders']), 'K'.number_format($metrics['sales_today_zmw'], 2).' sold today'],
        ] as [$label, $value, $detail])
            <article class="ot-card p-5">
                <p class="ot-eyebrow">{{ $label }}</p>
                <p class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $value }}</p>
                <p class="mt-2 text-xs text-[#6F6D68]">{{ $detail }}</p>
            </article>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-[minmax(0,1.5fr)_minmax(18rem,0.7fr)]">
        <section class="ot-card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#D9D3C9] px-5 py-4 sm:px-6">
                <div>
                    <p class="ot-eyebrow">Event performance</p>
                    <h3 class="mt-1 text-base font-extrabold">Your latest events</h3>
                </div>
                <a href="{{ route('events.index') }}" class="ot-button-secondary">All events</a>
            </div>
            <div class="divide-y divide-[#D9D3C9]">
                @forelse ($recent_events as $event)
                    @php
                        $sold = array_sum(array_column($event['ticket_types'] ?? [], 'quantity_sold'));
                        $capacity = array_sum(array_column($event['ticket_types'] ?? [], 'quantity_total'));
                        $progress = $capacity > 0 ? min(100, (int) round($sold / $capacity * 100)) : 0;
                    @endphp
                    <a href="{{ route('events.show', $event['slug']) }}" class="block px-5 py-4 transition hover:bg-[#FAF9F5] sm:px-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h4 class="text-sm font-extrabold">{{ $event['name'] }}</h4>
                                <p class="mt-1 text-xs text-[#6F6D68]">{{ \Illuminate\Support\Carbon::parse($event['starts_at'])->format('D, d M Y · H:i') }}</p>
                            </div>
                            <span class="rounded-full border border-[#D9D3C9] bg-[#FAF9F5] px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wide {{ $event['status'] === 'published' ? 'text-[#3F6B4A]' : 'text-[#6F6D68]' }}">{{ $event['status'] }}</span>
                        </div>
                        <div class="mt-4 flex items-center gap-3">
                            <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-[#E9E4DC]">
                                <div class="h-full rounded-full bg-[#3F6B4A]" style="width: {{ $progress }}%"></div>
                            </div>
                            <span class="shrink-0 text-[10px] font-bold text-[#6F6D68]">{{ number_format($sold) }} / {{ number_format($capacity) }} tickets</span>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-12 text-center">
                        <p class="text-sm font-bold">Your event list is empty.</p>
                        <p class="mt-1 text-xs text-[#6F6D68]">Create your first event to begin tracking sales.</p>
                        <a href="{{ route('events.create') }}" class="ot-button-primary mt-4">Create event</a>
                    </div>
                @endforelse
            </div>
        </section>

        <aside class="space-y-5">
            <section class="ot-card p-5 sm:p-6">
                <p class="ot-eyebrow">Gate activity</p>
                <div class="mt-3 flex items-end justify-between gap-3">
                    <p class="text-3xl font-extrabold">{{ number_format($metrics['check_in_rate'], 1) }}%</p>
                    <span class="rounded-full bg-[#F0F5F1] px-2.5 py-1 text-[10px] font-bold text-[#3F6B4A]">Check-in rate</span>
                </div>
                <p class="mt-2 text-xs leading-5 text-[#6F6D68]">Share of issued tickets marked as used across your events.</p>
                <p class="mt-5 border-t border-[#D9D3C9] pt-4 text-[10px] font-bold uppercase tracking-wider text-[#6F6D68]">Platform commission to date</p>
                <p class="mt-1 text-lg font-extrabold">K{{ number_format($metrics['platform_commission_zmw'], 2) }}</p>
                <p class="mt-1 text-[10px] leading-4 text-[#6F6D68]">Fee totals are informational; payouts and settlements are managed separately.</p>
            </section>

            <section class="ot-card overflow-hidden">
                <div class="border-b border-[#D9D3C9] px-5 py-4">
                    <p class="ot-eyebrow">Latest scans</p>
                    <h3 class="mt-1 text-sm font-extrabold">Gate activity log</h3>
                </div>
                <div class="divide-y divide-[#D9D3C9]">
                    @forelse ($recent_check_ins as $checkIn)
                        <div class="px-5 py-3.5">
                            <div class="flex items-center justify-between gap-3">
                                <p class="truncate text-xs font-bold">{{ $checkIn['attendee'] ?: $checkIn['ticket_code'] }}</p>
                                <span class="shrink-0 rounded-full px-2 py-1 text-[9px] font-extrabold uppercase {{ $checkIn['result'] === 'success' ? 'bg-[#F0F5F1] text-[#3F6B4A]' : ($checkIn['result'] === 'reversed' ? 'bg-[#FAF4E8] text-[#9A7235]' : 'bg-[#FAF0EF] text-[#A64A43]') }}">{{ $checkIn['result'] }}</span>
                            </div>
                            <p class="mt-1 truncate text-[10px] text-[#6F6D68]">{{ $checkIn['event'] }} · {{ \Illuminate\Support\Carbon::parse($checkIn['scanned_at'])->format('d M, H:i') }}</p>
                        </div>
                    @empty
                        <p class="px-5 py-7 text-center text-xs text-[#6F6D68]">Ticket scans will appear here.</p>
                    @endforelse
                </div>
            </section>
        </aside>
    </div>
@endsection
