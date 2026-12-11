@extends('layouts.organizer', ['title' => 'Series & Tours'])

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="ot-eyebrow">Multi-date tours &amp; conferences</p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight">Series &amp; Tours</h2>
        </div>
        <a href="{{ route('events.create') }}" class="ot-button-primary">+ Create multi-date series</a>
    </div>

    @if (count($seriesList))
        <div class="grid gap-5 xl:grid-cols-2">
            @foreach ($seriesList as $series)
                @php
                    $events = $series['events'] ?? [];
                    $ordersTotal = array_sum(array_column($events, 'orders_count'));
                    $ticketsTotal = array_sum(array_column($events, 'tickets_count'));
                    $firstStart = $events[0]['starts_at'] ?? null;
                @endphp
                <article class="ot-card overflow-hidden">
                    <a href="{{ route('series.show', $series['slug']) }}" class="group block">
                        <div class="relative aspect-[16/6] overflow-hidden bg-[#F1EBE1]">
                            @if (!empty($series['cover_image_path']))
                                <img src="{{ $series['cover_image_path'] }}" alt="" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.015]">
                            @else
                                <div class="flex h-full items-center justify-center bg-gradient-to-br from-[#E4D8C8] to-[#F5F3EF]">
                                    <span class="text-4xl font-extrabold tracking-tight text-[#1F1F1D]/15">OTICKET SERIES</span>
                                </div>
                            @endif
                            <span class="absolute left-4 top-4 rounded-full border border-white/60 bg-[#FAF9F5]/95 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wide {{ $series['status'] === 'published' ? 'text-[#3F6B4A]' : 'text-[#6F6D68]' }}">
                                {{ $series['status'] }} · {{ count($events) }} {{ \Illuminate\Support\Str::plural('date', count($events)) }}
                            </span>
                        </div>
                    </a>
                    <div class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="ot-eyebrow">
                                    {{ ucfirst($series['category']) }}
                                    @if ($firstStart)
                                        · Starts {{ \Illuminate\Support\Carbon::parse($firstStart)->format('D, d M Y') }}
                                    @endif
                                </p>
                                <h3 class="mt-2 text-lg font-extrabold tracking-tight">{{ $series['title'] }}</h3>
                                @if (!empty($series['subtitle']))
                                    <p class="mt-1 text-xs text-[#6F6D68]">{{ $series['subtitle'] }}</p>
                                @endif
                            </div>
                            <a href="{{ route('series.show', $series['slug']) }}" class="ot-button-secondary">Manage dates</a>
                        </div>

                        <div class="mt-5 grid grid-cols-3 divide-x divide-[#D9D3C9] rounded-xl border border-[#D9D3C9] bg-[#FAF9F5] py-3 text-center">
                            <div><p class="text-lg font-extrabold">{{ number_format(count($events)) }}</p><p class="mt-1 text-[9px] font-bold uppercase tracking-wider text-[#6F6D68]">Dates</p></div>
                            <div><p class="text-lg font-extrabold">{{ number_format($ordersTotal) }}</p><p class="mt-1 text-[9px] font-bold uppercase tracking-wider text-[#6F6D68]">Orders</p></div>
                            <div><p class="text-lg font-extrabold">{{ number_format($ticketsTotal) }}</p><p class="mt-1 text-[9px] font-bold uppercase tracking-wider text-[#6F6D68]">Tickets</p></div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <section class="ot-card px-6 py-16 text-center">
            <p class="ot-eyebrow">Tours, residencies &amp; multi-day conferences</p>
            <h2 class="mt-3 text-xl font-extrabold">No event series yet</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#6F6D68]">Create a multi-date event to group tour stops or conference days under one shared landing page.</p>
            <a href="{{ route('events.create') }}" class="ot-button-primary mt-6">Create multi-date series</a>
        </section>
    @endif
@endsection
