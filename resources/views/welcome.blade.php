<x-layouts.app>

    {{-- ── 01. HERO & EDITORIAL STATEMENT ────────────────────────────────────── --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-16 pb-10">
        <div class="max-w-4xl">
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded bg-[#E8DDCA] text-[#1F1F1D] text-xs font-bold uppercase tracking-wider mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#1F1F1D]"></span>
                Universal Ticketing Platform &middot; Zambia
            </div>

            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight text-[#1F1F1D] leading-[1.08]">
                Tickets made simple.
            </h1>

            <p class="text-base sm:text-lg lg:text-xl text-[#6F6D68] max-w-2xl font-normal leading-relaxed mt-4">
                Discover and book live concerts, intercity travel, conferences, and premium services across Zambia — backed by instant Mobile Money checkout.
            </p>
        </div>

        {{-- ── 02. UNIFIED SEARCH & DISCOVERY BAR ─────────────────────────────── --}}
        <div class="mt-8 sm:mt-10 bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-3 sm:p-4 shadow-sm" id="discovery-section">
            <form action="{{ route('home') }}" method="GET" class="space-y-3">

                {{-- Type Tabs: All | Events | Travel | Services --}}
                <div class="flex items-center gap-1 overflow-x-auto no-scrollbar pb-1 sm:pb-0 border-b border-[#D9D3C9]/70 mb-3">
                    @php
                        $types = [
                            'all' => ['label' => 'All Bookings', 'count' => $counts['all'] ?? 0],
                            'events' => ['label' => 'Events', 'count' => $counts['events'] ?? 0],
                            'travel' => ['label' => 'Travel & Transit', 'count' => $counts['travel'] ?? 0],
                            'services' => ['label' => 'Services', 'count' => $counts['services'] ?? 0],
                        ];
                    @endphp

                    @foreach($types as $typeKey => $typeData)
                        <a href="{{ route('home', array_merge(request()->query(), ['type' => $typeKey, 'category' => 'all'])) }}"
                           class="shrink-0 inline-flex items-center gap-2 px-3.5 py-2 text-xs sm:text-sm font-semibold rounded-md transition-colors {{ $activeType === $typeKey ? 'bg-[#1F1F1D] text-[#FAF9F5]' : 'text-[#6F6D68] hover:text-[#1F1F1D] hover:bg-[#F1EBE1]' }}">
                            <span>{{ $typeData['label'] }}</span>
                            <span class="text-[10px] font-mono px-1.5 py-0.5 rounded {{ $activeType === $typeKey ? 'bg-[#FFFFFF]/20 text-[#FAF9F5]' : 'bg-[#D9D3C9]/60 text-[#6F6D68]' }}">
                                {{ $typeData['count'] }}
                            </span>
                        </a>
                    @endforeach
                </div>

                {{-- Input Row --}}
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <input type="hidden" name="type" value="{{ $activeType }}">

                    {{-- Search Keyword Input --}}
                    <div class="sm:col-span-6 lg:col-span-7 relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#6F6D68] pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35"></path>
                            </svg>
                        </span>
                        <input type="text"
                               name="q"
                               value="{{ $searchQuery }}"
                               placeholder="Search by name, venue, city, or route..."
                               class="w-full bg-[#FAF9F5] border border-[#D9D3C9] text-sm text-[#1F1F1D] placeholder-[#6F6D68] rounded-lg pl-10 pr-3 py-2.5 outline-none focus:border-[#1F1F1D] focus:bg-[#FFFFFF] transition-all">
                    </div>

                    {{-- Category Select --}}
                    <div class="sm:col-span-4 lg:col-span-3">
                        <select name="category"
                                class="w-full bg-[#FAF9F5] border border-[#D9D3C9] text-sm text-[#1F1F1D] rounded-lg px-3 py-2.5 outline-none focus:border-[#1F1F1D] focus:bg-[#FFFFFF] transition-all">
                            <option value="all">All Categories</option>
                            <option value="music" {{ $activeCategory === 'music' ? 'selected' : '' }}>Music & Concerts</option>
                            <option value="tech" {{ $activeCategory === 'tech' ? 'selected' : '' }}>Tech & Business</option>
                            <option value="festival" {{ $activeCategory === 'festival' ? 'selected' : '' }}>Festivals</option>
                            <option value="sports" {{ $activeCategory === 'sports' ? 'selected' : '' }}>Sports</option>
                            <option value="arts" {{ $activeCategory === 'arts' ? 'selected' : '' }}>Arts & Dining</option>
                            <option value="travel" {{ $activeCategory === 'travel' ? 'selected' : '' }}>Intercity Travel</option>
                            <option value="services" {{ $activeCategory === 'services' ? 'selected' : '' }}>Services & Lounges</option>
                        </select>
                    </div>

                    {{-- Submit Button --}}
                    <div class="sm:col-span-2 lg:col-span-2">
                        <button type="submit" class="btn-primary w-full py-2.5 text-sm" id="search-submit">
                            Search
                        </button>
                    </div>
                </div>

            </form>
        </div>

        {{-- Category Pills Row --}}
        <div class="flex items-center gap-2 mt-4 overflow-x-auto no-scrollbar py-1 text-xs">
            <span class="text-[#6F6D68] font-bold uppercase tracking-wider text-[11px] shrink-0 mr-1">Filter:</span>

            @php
                $quickCategories = [
                    ['slug' => 'all', 'label' => 'All'],
                    ['slug' => 'music', 'label' => 'Music'],
                    ['slug' => 'travel', 'label' => 'Travel'],
                    ['slug' => 'tech', 'label' => 'Tech'],
                    ['slug' => 'festival', 'label' => 'Festivals'],
                    ['slug' => 'sports', 'label' => 'Sports'],
                    ['slug' => 'services', 'label' => 'Services'],
                    ['slug' => 'arts', 'label' => 'Arts'],
                ];
            @endphp

            @foreach($quickCategories as $qc)
                <a href="{{ route('home', array_merge(request()->query(), ['category' => $qc['slug']])) }}"
                   class="shrink-0 px-3 py-1.5 rounded border transition-colors {{ $activeCategory === $qc['slug'] ? 'bg-[#E8DDCA] text-[#1F1F1D] font-bold border-[#C8BFB2]' : 'bg-[#FFFFFF] text-[#6F6D68] hover:text-[#1F1F1D] border-[#D9D3C9]' }}">
                    {{ $qc['label'] }}
                </a>
            @endforeach

            @if($searchQuery !== '' || $activeCategory !== 'all' || $activeType !== 'all')
                <a href="{{ route('home') }}" class="shrink-0 ml-auto text-xs text-[#A64A43] hover:underline font-semibold">
                    Clear filters &times;
                </a>
            @endif
        </div>
    </section>

    {{-- ── 03. FEATURED SPOTLIGHT TICKET ──────────────────────────────────────── --}}
    @if($featuredEvent && $searchQuery === '' && $activeCategory === 'all' && $activeType === 'all')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden shadow-sm">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">

                {{-- Left: Visual & Details (8 cols) --}}
                <div class="lg:col-span-8 p-6 sm:p-8 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <span class="inline-block text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-[#1F1F1D] text-[#FAF9F5]">
                                Featured Booking
                            </span>
                            <span class="text-xs font-semibold text-[#6F6D68] uppercase tracking-wider">
                                {{ $featuredEvent->category_label }}
                            </span>
                        </div>

                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#1F1F1D] tracking-tight leading-tight mb-3">
                            <a href="{{ route('events.show', $featuredEvent->slug) }}" class="hover:underline">
                                {{ $featuredEvent->name }}
                            </a>
                        </h2>

                        <p class="text-sm text-[#6F6D68] leading-relaxed max-w-2xl mb-6">
                            {{ Str::limit($featuredEvent->description, 180) }}
                        </p>
                    </div>

                    {{-- Metadata Strip --}}
                    <div class="pt-6 border-t border-[#D9D3C9] grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider font-bold text-[#6F6D68] mb-0.5">Date & Time</span>
                            <span class="font-bold text-[#1F1F1D]">{{ $featuredEvent->starts_at->format('D, d M Y') }}</span>
                            <span class="block text-[#6F6D68]">{{ $featuredEvent->starts_at->format('H:i') }} CAT</span>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider font-bold text-[#6F6D68] mb-0.5">Location / Venue</span>
                            <span class="font-bold text-[#1F1F1D] truncate block">{{ $featuredEvent->venue_name }}</span>
                            <span class="text-[#6F6D68] truncate block">{{ Str::before($featuredEvent->venue_address, ',') }}</span>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <span class="block text-[10px] uppercase tracking-wider font-bold text-[#6F6D68] mb-0.5">Organiser</span>
                            <span class="font-semibold text-[#1F1F1D] truncate block">{{ $featuredEvent->organizer->name ?? 'Verified Partner' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Right: Ticket Stub Section with Perforation (4 cols) --}}
                <div class="lg:col-span-4 bg-[#F1EBE1] border-t lg:border-t-0 lg:border-l border-dashed border-[#D9D3C9] p-6 sm:p-8 flex flex-col justify-between relative">
                    {{-- Visual ticket punch notches on desktop --}}
                    <div class="hidden lg:block absolute -left-2.5 top-8 w-5 h-5 rounded-full bg-[#FAF9F5] border border-[#D9D3C9]"></div>
                    <div class="hidden lg:block absolute -left-2.5 bottom-8 w-5 h-5 rounded-full bg-[#FAF9F5] border border-[#D9D3C9]"></div>

                    <div>
                        <div class="flex items-center justify-between text-xs text-[#6F6D68] font-mono mb-4 pb-3 border-b border-[#D9D3C9]">
                            <span>SPOTLIGHT PASS</span>
                            <span>OT-{{ substr(md5($featuredEvent->id), 0, 6) }}</span>
                        </div>

                        <div class="aspect-video rounded-lg overflow-hidden border border-[#D9D3C9] mb-4">
                            <img src="{{ $featuredEvent->cover_image_path }}" alt="{{ $featuredEvent->name }}" class="w-full h-full object-cover">
                        </div>

                        <div class="space-y-1 mb-6">
                            <span class="text-xs uppercase tracking-wider font-semibold text-[#6F6D68]">Starting from</span>
                            <div class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D]">
                                @if($featuredEvent->starting_price)
                                    K{{ number_format($featuredEvent->starting_price, 2) }}
                                @else
                                    Free Pass
                                @endif
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('events.show', $featuredEvent->slug) }}" class="btn-primary w-full py-3 text-sm justify-center" id="featured-book-now">
                        Book Tickets &rarr;
                    </a>
                </div>

            </div>
        </div>
    </section>
    @endif

    {{-- ── 04. BOOKINGS CATALOG GRID ─────────────────────────────────────────── --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" id="events">

        {{-- Section Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[#D9D3C9]">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-[#6F6D68] mb-1">
                    01 / Directory
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">
                    @if($activeType === 'travel')
                        Intercity Travel & Shuttles
                    @elseif($activeType === 'services')
                        Concierge & Lounge Services
                    @elseif($activeType === 'events')
                        Concerts, Tech & Live Events
                    @else
                        Universal Bookings
                    @endif
                </h2>
            </div>

            <div class="text-xs font-semibold text-[#6F6D68]">
                Showing {{ $allEvents->count() }} {{ Str::plural('option', $allEvents->count()) }} available
            </div>
        </div>

        @if($allEvents->isEmpty())
            <div class="text-center py-20 bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl mt-8 p-8">
                <div class="w-12 h-12 rounded-full bg-[#F1EBE1] flex items-center justify-center mx-auto mb-3 text-[#6F6D68]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35"></path>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-[#1F1F1D] mb-1">No bookings found</h3>
                <p class="text-sm text-[#6F6D68] max-w-sm mx-auto mb-5">
                    We couldn't find any results matching your search criteria. Try clearing filters or exploring another category.
                </p>
                <a href="{{ route('home') }}" class="btn-secondary text-xs">View All Bookings</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
                @foreach($allEvents as $item)
                    <article class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-lg overflow-hidden flex flex-col group hover:border-[#1F1F1D] transition-all duration-150"
                             id="event-card-{{ $item->id }}">

                        {{-- Card Header & Image --}}
                        <div class="relative aspect-[16/10] bg-[#F1EBE1] overflow-hidden border-b border-[#D9D3C9]">
                            @if($item->cover_image_path)
                                <img src="{{ $item->cover_image_path }}"
                                     alt="{{ $item->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-102 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-[#6F6D68] font-mono text-xs">
                                    OTicket Pass
                                </div>
                            @endif

                            {{-- Category Badge --}}
                            <div class="absolute top-3 left-3">
                                <span class="inline-block bg-[#1F1F1D] text-[#FAF9F5] text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded">
                                    {{ $item->category_label }}
                                </span>
                            </div>

                            {{-- Date Badge --}}
                            <div class="absolute top-3 right-3 bg-[#FFFFFF]/95 backdrop-blur-sm border border-[#D9D3C9] rounded px-2 py-1 text-center min-w-11 shadow-xs">
                                <div class="text-[9px] font-bold uppercase tracking-wider text-[#6F6D68] leading-none">{{ $item->starts_at->format('M') }}</div>
                                <div class="text-sm font-extrabold text-[#1F1F1D] leading-tight">{{ $item->starts_at->format('d') }}</div>
                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                {{-- Metadata Row --}}
                                <div class="flex items-center gap-1.5 text-xs text-[#6F6D68] font-medium mb-2 truncate">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                    <span class="truncate">{{ $item->venue_name }}</span>
                                    <span>&middot;</span>
                                    <span class="shrink-0">{{ $item->starts_at->format('H:i') }}</span>
                                </div>

                                {{-- Title --}}
                                <h3 class="font-bold text-lg text-[#1F1F1D] group-hover:underline leading-snug line-clamp-2 mb-2">
                                    <a href="{{ route('events.show', $item->slug) }}">
                                        {{ $item->name }}
                                    </a>
                                </h3>

                                {{-- Description Snippet --}}
                                <p class="text-xs text-[#6F6D68] line-clamp-2 leading-relaxed mb-4">
                                    {{ $item->description }}
                                </p>
                            </div>

                            {{-- Card Footer --}}
                            <div class="pt-4 border-t border-[#D9D3C9] flex items-center justify-between mt-auto">
                                <div>
                                    <span class="block text-[10px] uppercase tracking-wider text-[#6F6D68] font-semibold">Starting from</span>
                                    <div class="text-base font-extrabold text-[#1F1F1D]">
                                        @if($item->starting_price !== null)
                                            K{{ number_format($item->starting_price, 2) }}
                                        @else
                                            Free
                                        @endif
                                    </div>
                                </div>

                                <a href="{{ route('events.show', $item->slug) }}"
                                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#1F1F1D] group-hover:translate-x-0.5 transition-transform"
                                   id="view-event-{{ $item->id }}">
                                    <span>View details</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>

                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ── 05. UNIVERSAL VALUE PROPOSITION (3-COLUMN EDITORIAL STRIP) ─────────── --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 border-t border-[#D9D3C9]">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">

            {{-- 01 Events --}}
            <div class="space-y-3">
                <div class="text-xs font-mono font-bold text-[#6F6D68]">01 / EVENTS</div>
                <h3 class="text-lg font-bold text-[#1F1F1D]">Live music & conferences</h3>
                <p class="text-sm text-[#6F6D68] leading-relaxed">
                    Concert passes, tech summit registrations, and sports match tickets delivered straight to your account with encrypted digital QR codes.
                </p>
                <a href="{{ route('home', ['type' => 'events']) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#1F1F1D] hover:underline">
                    Browse events &rarr;
                </a>
            </div>

            {{-- 02 Travel --}}
            <div class="space-y-3">
                <div class="text-xs font-mono font-bold text-[#6F6D68]">02 / TRAVEL</div>
                <h3 class="text-lg font-bold text-[#1F1F1D]">Verified intercity transport</h3>
                <p class="text-sm text-[#6F6D68] leading-relaxed">
                    Executive coach journeys from Lusaka to Livingstone, airport safari shuttles, and lake crossings with transparent scheduled departures.
                </p>
                <a href="{{ route('home', ['type' => 'travel']) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#1F1F1D] hover:underline">
                    Explore travel &rarr;
                </a>
            </div>

            {{-- 03 Services --}}
            <div class="space-y-3">
                <div class="text-xs font-mono font-bold text-[#6F6D68]">03 / SERVICES</div>
                <h3 class="text-lg font-bold text-[#1F1F1D]">Airport lounges & private tours</h3>
                <p class="text-sm text-[#6F6D68] leading-relaxed">
                    Fast-track airport clearance, executive meeting day pods at Mulungushi, and curated Victoria Falls heritage naturalist tours.
                </p>
                <a href="{{ route('home', ['type' => 'services']) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#1F1F1D] hover:underline">
                    Explore services &rarr;
                </a>
            </div>

        </div>
    </section>

    {{-- ── 06. ORGANIZER / HOST PARTNER STRIP ──────────────────────────────────── --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="bg-[#F1EBE1] border border-[#D9D3C9] rounded-xl p-8 sm:p-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="max-w-xl">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#6F6D68] block mb-1">
                    Ticketing Infrastructure
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">
                    Issue tickets for your event or transit route.
                </h2>
                <p class="text-sm text-[#6F6D68] leading-relaxed mt-2">
                    Accept Airtel Money, MTN MoMo, and Zamtel instantly. Real-time attendee analytics, offline gate scanning, and rapid automated payout disbursement.
                </p>
            </div>

            <div class="shrink-0 flex items-center gap-3">
                <a href="{{ route('register') }}" class="btn-primary py-3 px-6 text-sm" id="host-register-btn">
                    Create Partner Account
                </a>
            </div>
        </div>
    </section>

</x-layouts.app>
