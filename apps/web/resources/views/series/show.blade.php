<x-layouts.app :title="$series->title" :metaDescription="Str::limit($series->description, 160)">
    @php
        $firstDate = $dates->first()?->starts_at;
        $lastDate = $dates->last()?->starts_at;
        $dateRangeLabel = match (true) {
            ! $firstDate => 'Schedule TBA',
            ! $lastDate || $firstDate->isSameDay($lastDate) => $firstDate->format('D, j M Y'),
            $firstDate->isSameMonth($lastDate) => $firstDate->format('j').' – '.$lastDate->format('j M Y'),
            default => $firstDate->format('j M').' – '.$lastDate->format('j M Y'),
        };
    @endphp

    <div class="mx-auto max-w-7xl px-3 pb-16 pt-4 sm:px-6 sm:pt-6 lg:px-8">
        <div class="mb-4 flex items-center justify-between gap-4 px-1">
            <a href="{{ route('events.index') }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-bold text-[#75675B] transition hover:bg-[#EFE6D9] hover:text-[#38251B]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
                </svg>
                All experiences
            </a>
            <div class="hidden items-center gap-2 text-xs font-semibold text-[#9A8877] sm:flex">
                <span class="text-[#493126]">Pick a date</span>
                <span aria-hidden="true">·</span>
                <span>Choose a pass</span>
                <span aria-hidden="true">·</span>
                <span>Enjoy the moment</span>
            </div>
        </div>

        <section class="relative isolate min-h-[380px] overflow-hidden rounded-[30px] rounded-b-[48px] bg-[#38251B] shadow-[0_28px_65px_-36px_rgba(54,34,21,0.6)] sm:min-h-[460px] sm:rounded-[40px] sm:rounded-b-[64px]">
            @if($series->cover_image_path)
                <img src="{{ $series->cover_image_path }}" alt="" class="absolute inset-0 h-full w-full object-cover">
            @else
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_#A56F45,_#38251B_68%)]"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-[#1D1510]/95 via-[#241912]/60 to-[#241912]/20"></div>

            <div class="relative z-10 flex min-h-[380px] flex-col justify-end px-5 pb-9 pt-20 text-[#FFFCF6] sm:min-h-[460px] sm:px-10 sm:pb-12 lg:px-16">
                <div class="mb-4 flex flex-wrap items-center gap-2">
                    <span class="rounded-full border border-white/25 bg-white/15 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-white backdrop-blur-md sm:text-xs">
                        {{ $series->category_label }}
                    </span>
                    @if($series->subtitle)
                        <span class="rounded-full bg-[#FFFCF6] px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#493126]">
                            {{ $series->subtitle }}
                        </span>
                    @endif
                    <span class="text-xs font-semibold text-white/80 sm:text-sm">
                        {{ $dates->count() }} {{ Str::plural('date', $dates->count()) }} · {{ $dateRangeLabel }}
                    </span>
                </div>

                <h1 class="max-w-4xl text-[clamp(2.4rem,7vw,5rem)] leading-[1.02] tracking-[-0.04em] text-white">
                    {{ $series->title }}
                </h1>

                @if($series->organizer)
                    <p class="mt-4 text-sm font-semibold text-white/80">
                        Presented by <span class="text-[#F1D6B2]">{{ $series->organizer->name }}</span>
                    </p>
                @endif
            </div>
        </section>

        <div class="mt-8 grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">
            <section class="space-y-4 lg:col-span-8" aria-labelledby="series-dates-heading">
                <div class="flex flex-wrap items-end justify-between gap-3 px-1">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#A56F45]">Schedule &amp; stops</p>
                        <h2 id="series-dates-heading" class="mt-1 text-2xl text-[#38251B] sm:text-3xl">
                            Select a date
                        </h2>
                    </div>
                    <p class="text-xs font-semibold text-[#75675B]">
                        {{ $dates->count() }} {{ Str::plural('event', $dates->count()) }} available
                    </p>
                </div>

                <div class="space-y-3">
                    @forelse($dates as $dateEvent)
                        @php($minPrice = $dateEvent->ticketTypes->first()?->price)
                        <article class="group flex flex-col justify-between gap-4 rounded-[26px] border border-[#E8DDCA] bg-[#FFFCF6] p-4 shadow-[0_14px_35px_-28px_rgba(54,34,21,0.42)] transition hover:border-[#CDB99F] sm:flex-row sm:items-center sm:p-5">
                            <div class="flex items-start gap-4 sm:items-center">
                                <div class="flex w-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-[#F3E9DA] px-2 py-2.5 text-center text-[#38251B]">
                                    <span class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#A56F45]">{{ $dateEvent->starts_at->format('M') }}</span>
                                    <span class="mt-0.5 text-2xl font-bold leading-none">{{ $dateEvent->starts_at->format('j') }}</span>
                                    <span class="mt-1 text-[10px] font-semibold text-[#75675B]">{{ $dateEvent->starts_at->format('D') }}</span>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-[#8F7F6F]">
                                        <time datetime="{{ $dateEvent->starts_at->toIso8601String() }}">{{ $dateEvent->starts_at->format('l, j M Y · H:i') }} CAT</time>
                                        @if($dateEvent->ends_at)
                                            <span> – {{ $dateEvent->ends_at->format('H:i') }}</span>
                                        @endif
                                    </p>
                                    <h3 class="mt-1 text-lg text-[#38251B] sm:text-xl">{{ $dateEvent->name }}</h3>
                                    <p class="mt-1 text-xs font-semibold text-[#6F6D68]">
                                        {{ $dateEvent->venue_name }}@if($dateEvent->venue_address) · {{ $dateEvent->venue_address }}@endif
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-3 border-t border-dashed border-[#E8DDCA] pt-3 sm:shrink-0 sm:border-t-0 sm:pt-0">
                                <div class="text-left sm:text-right">
                                    @if($minPrice !== null)
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#8F7F6F]">Tickets</p>
                                        <p class="text-sm font-extrabold text-[#A96509]">
                                            {{ (float) $minPrice === 0.0 ? 'Free' : 'From K'.number_format((float) $minPrice, 2) }}
                                        </p>
                                    @else
                                        <p class="text-xs font-semibold text-[#8F7F6F]">TBA</p>
                                    @endif
                                </div>
                                <a href="{{ route('events.show', $dateEvent->slug) }}" class="btn-primary shrink-0">
                                    Get tickets <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-[26px] border border-dashed border-[#D9C9B5] bg-[#FFFCF6] p-8 text-center">
                            <p class="text-sm font-semibold text-[#75675B]">No upcoming dates are currently scheduled for this series.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <aside class="space-y-5 lg:col-span-4">
                <div class="rounded-[26px] border border-[#E8DDCA] bg-[#FFFCF6] p-5 shadow-[0_14px_35px_-28px_rgba(54,34,21,0.42)] sm:p-7">
                    <div class="flex items-center justify-between gap-4 border-b border-dashed border-[#E8DDCA] pb-4">
                        <div>
                            <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#A56F45]">Hosted by</p>
                            <h2 class="mt-1 text-lg text-[#38251B]">{{ $series->organizer->name ?? 'Verified Partner' }}</h2>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#EEF2E8] px-3 py-1.5 text-xs font-bold text-[#52633C]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                            </svg>
                            Verified
                        </span>
                    </div>
                    @if($series->description)
                        <div class="pt-5">
                            <h3 class="text-base text-[#38251B]">About this series</h3>
                            <p class="mt-2 whitespace-pre-line text-sm leading-7 text-[#75675B]">{{ $series->description }}</p>
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app>
