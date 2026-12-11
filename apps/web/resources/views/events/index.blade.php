<x-layouts.app title="Explore events and experiences" metaDescription="Browse upcoming events, travel, and experiences across Zambia.">
    <section class="home-hero relative isolate w-full overflow-hidden bg-[#38251B] text-[#FFFCF6]" aria-labelledby="events-hero-title">
        <div class="home-hero-waves pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_50%_0%,rgba(255,252,246,0.12),transparent_58%)]"></div>

        <div class="home-hero-content relative z-10 mx-auto w-full max-w-7xl px-4 pb-2 pt-20 sm:px-6 sm:pb-2 sm:pt-24 lg:px-8 lg:pt-24">
            <div class="home-hero-intro mx-auto w-full max-w-4xl text-center">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.24em] text-[#E4C9A6] sm:text-xs">
                    Find your next plan
                </p>
                <h1 id="events-hero-title" class="home-hero-title mx-auto mt-5 max-w-4xl text-[clamp(1.875rem,3vw,2.25rem)] font-extrabold leading-[1.05] tracking-[-0.04em] text-white">
                    Explore what’s on.
                </h1>
                <p class="home-hero-description mx-auto mt-4 max-w-2xl text-sm leading-7 text-white/75 sm:text-lg sm:leading-8">
                    Browse live events, journeys, and experiences happening across Zambia.
                </p>

                <form action="{{ route('events.index') }}" method="GET" role="search" class="home-hero-search mx-auto mt-6 grid h-[50px] w-full max-w-2xl grid-cols-1 rounded-full border border-white/20 bg-white/10 p-1.5 shadow-[inset_0_1px_0_rgba(255,255,255,0.16),0_18px_45px_-24px_rgba(10,8,6,0.7)] backdrop-blur-2xl">
                    <input type="hidden" name="type" value="{{ $activeType }}">
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                    <label class="flex min-w-0 items-center gap-2 px-2 sm:gap-3 sm:pl-3">
                        <span class="sr-only">Search events, places or routes</span>
                        <svg class="h-4 w-4 shrink-0 text-white/65 sm:h-5 sm:w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35"></path>
                        </svg>
                        <input
                            type="search"
                            name="q"
                            value="{{ $searchQuery }}"
                            placeholder="Search events, places or routes"
                            class="min-w-0 flex-1 bg-transparent py-2 text-xs text-white outline-none placeholder:text-white/60 sm:text-sm"
                        >
                    </label>
                </form>
            </div>
        </div>

        <x-discovery.trending-events :events="$featuredEvents" />
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-16 pt-10 sm:px-6 sm:pt-12 lg:px-8" aria-labelledby="events-list-title">
        <div class="mb-6 flex items-end justify-between gap-4">
            <div>
                <p class="mb-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#A56F45]">A good time starts here</p>
                <h2 id="events-list-title" class="text-xl font-extrabold tracking-tight text-[#38251B] sm:text-2xl">Upcoming plans</h2>
            </div>
            <p class="text-right text-xs font-medium text-[#8F7F6F] sm:text-sm">
                {{ $allEvents->count() }} {{ Str::plural('experience', $allEvents->count()) }}
            </p>
        </div>

        @if($allEvents->isEmpty())
            <div class="rounded-[30px] border border-dashed border-[#D9C9B5] bg-[#FFFCF6] px-6 py-16 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[#F1E6D7] text-[#8B6242]">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-extrabold text-[#38251B]">Nothing matches just yet</h3>
                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-[#8F7F6F]">Try a different search and see what’s coming up.</p>
                <a href="{{ route('events.index') }}" class="btn-secondary mt-6">Reset discovery</a>
            </div>
        @else
            <div class="grid grid-cols-2 justify-items-center gap-x-3 gap-y-7 sm:gap-x-5 sm:gap-y-9 md:grid-cols-[repeat(auto-fill,minmax(240px,1fr))]">
                @foreach($allEvents as $event)
                    @php
                        $isSeries = $event instanceof \App\Models\EventSeries;
                        $startingPrice = $event->discovery_starting_price;
                    @endphp

                    <a href="{{ $event->discovery_url }}" class="group block w-full min-w-0 max-w-[240px]">
                        <div class="relative aspect-square overflow-hidden rounded-[28px] bg-[#E8DDCA]">
                            @if($event->cover_image_path)
                                <img src="{{ $event->cover_image_path }}" alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
                            @else
                                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_#C49B72,_#493126_75%)]"></div>
                            @endif
                            @if($isSeries)
                                <span class="absolute left-3 top-3 rounded-full bg-[#FFFCF6]/95 px-2.5 py-1 text-[10px] font-extrabold text-[#493126] shadow-sm">
                                    {{ $event->discovery_date_badge }}
                                </span>
                            @endif
                        </div>

                        <h3 class="mt-3 line-clamp-2 min-h-10 text-sm font-extrabold leading-5 tracking-tight text-[#38251B] sm:text-lg sm:leading-6">
                            {{ $event->name }}
                        </h3>
                        <p class="mt-1 line-clamp-2 text-[10px] leading-4 text-[#75675B] sm:text-xs sm:leading-5">
                            @if($isSeries)
                                <span>{{ $event->discovery_date_summary }}</span>
                            @else
                                <time datetime="{{ $event->starts_at->toIso8601String() }}">{{ $event->starts_at->format('D, M j · g:i A') }}</time>
                            @endif
                            <span aria-hidden="true"> - </span>
                            <span>{{ $event->venue_name }}</span>
                        </p>
                        <span class="mt-2 inline-flex max-w-full items-center gap-1.5 rounded-full bg-white px-2.5 py-1.5 text-[10px] font-extrabold sm:px-3 sm:text-xs">
                            <svg class="h-4 w-4 shrink-0 text-[#A96509]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 8A2.5 2.5 0 0 0 7 5.5h10A2.5 2.5 0 0 0 19.5 8v.25a2.25 2.25 0 0 0 0 4.5V13A2.5 2.5 0 0 0 17 15.5H7a2.5 2.5 0 0 0-2.5-2.5v-.25a2.25 2.25 0 0 0 0-4.5z"></path>
                                <path stroke-linecap="round" stroke-dasharray="1 2" d="M12 7v9"></path>
                            </svg>
                            @if($startingPrice !== null)
                                <span class="truncate text-[#A96509]">{{ (float) $startingPrice === 0.0 ? 'Free' : 'From K'.number_format((float) $startingPrice, 2) }}</span>
                            @else
                                <span class="truncate text-[#A96509]">Price coming soon</span>
                            @endif
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.app>
