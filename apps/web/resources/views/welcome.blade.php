<x-layouts.app
    title="OTicket - Discover what's happening in Zambia"
    metaDescription="Find live events, city escapes, and experiences worth showing up for with OTicket."
>
    @php
        $categories = [
            ['slug' => 'music', 'icon' => 'music.svg', 'label' => 'Music & concerts', 'description' => 'Live sets and big nights'],
            ['slug' => 'festival', 'icon' => 'festival.svg', 'label' => 'Festivals', 'description' => 'Celebrations worth sharing'],
            ['slug' => 'tech', 'icon' => 'tech.svg', 'label' => 'Tech & business', 'description' => 'Fresh ideas and new voices'],
            ['slug' => 'sports', 'icon' => 'sports.svg', 'label' => 'Sports', 'description' => 'The moments that bring us together'],
            ['slug' => 'arts', 'icon' => 'arts.svg', 'label' => 'Arts & dining', 'description' => 'Good food, art, and company'],
            ['slug' => 'nightlife', 'icon' => 'nightlife.svg', 'label' => 'Nightlife', 'description' => 'Make a night of it'],
            ['slug' => 'travel', 'icon' => 'travel.svg', 'label' => 'Travel', 'description' => 'Journeys beyond the usual'],
            ['slug' => 'services', 'icon' => 'experiences.svg', 'label' => 'Experiences', 'description' => 'Tours, lounges, and more'],
        ];
    @endphp

    <section class="home-hero relative isolate w-full overflow-hidden bg-[#38251B] text-[#FFFCF6]">
        <div class="home-hero-waves pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_50%_0%,rgba(255,252,246,0.12),transparent_58%)]"></div>

        <div class="home-hero-content relative z-10 mx-auto w-full max-w-7xl px-4 pb-2 pt-20 sm:px-6 sm:pb-2 sm:pt-24 lg:px-8 lg:pt-24">
            <div class="home-hero-intro mx-auto w-full max-w-4xl text-center">
                
                <h1 class="home-hero-title mx-auto mt-5 max-w-4xl text-[clamp(2.4rem,6vw,4rem)] font-extrabold leading-[1.05] tracking-[-0.04em] text-white">
                    Find something worth showing up for.
                </h1>
                <p class="home-hero-description mx-auto mt-4 max-w-2xl text-sm leading-7 text-white/75 sm:text-lg sm:leading-8">
                    Discover live music, celebrations, new places, and experiences to remember.
                </p>

                <form action="{{ route('events.index') }}" method="GET" role="search" class="home-hero-search mx-auto mt-6 grid h-[50px] w-full max-w-2xl grid-cols-1 rounded-full border border-white/20 bg-white/10 p-1.5 shadow-[inset_0_1px_0_rgba(255,255,255,0.16),0_18px_45px_-24px_rgba(10,8,6,0.7)] backdrop-blur-2xl">
                    <label class="flex min-w-0 items-center gap-2 px-2 sm:gap-3 sm:pl-3">
                        <span class="sr-only">Search events and experiences</span>
                        <svg class="h-4 w-4 shrink-0 text-white/65 sm:h-5 sm:w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35"></path>
                        </svg>
                        <input
                            type="search"
                            name="q"
                            placeholder="Search events, places or routes"
                            class="min-w-0 flex-1 bg-transparent py-2 text-xs text-white outline-none placeholder:text-white/60 sm:text-sm"
                        >
                    </label>
                </form>
            </div>
        </div>

        <x-discovery.trending-events :events="$featuredEvents" />
    </section>

        <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8" aria-labelledby="categories-title">
            <div x-data="{ scroll(direction) { const track = this.$refs.track; track.scrollBy({ left: direction * Math.max(track.clientWidth * 0.8, 240), behavior: 'smooth' }); } }">
                <div class="mb-6 flex items-end justify-between gap-4">
                    <div>
                        <p class="mb-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#A56F45]">Pick your kind of plan</p>
                        <h2 id="categories-title" class="text-2xl font-extrabold tracking-tight text-[#38251B] sm:text-3xl">Find your scene</h2>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <a href="{{ route('events.index') }}" class="inline-flex items-center rounded-full border border-[#E8DDCA] bg-[#FFFCF6] px-4 py-2 text-sm font-bold text-[#493126] shadow-[0_3px_0_#D2C1AC] transition hover:-translate-y-0.5 hover:bg-[#F8F0E5]">
                            All events <span class="ml-1" aria-hidden="true">&rarr;</span>
                        </a>
                        <div class="hidden gap-2 sm:flex">
                            <button type="button" @click="scroll(-1)" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#E8DDCA] bg-[#FFFCF6] text-[#493126] shadow-[0_3px_0_#D2C1AC] transition hover:-translate-y-0.5 hover:bg-[#F8F0E5]" aria-label="Scroll categories left">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 6-6-6 6-6"/></svg>
                            </button>
                            <button type="button" @click="scroll(1)" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#E8DDCA] bg-[#FFFCF6] text-[#493126] shadow-[0_3px_0_#D2C1AC] transition hover:-translate-y-0.5 hover:bg-[#F8F0E5]" aria-label="Scroll categories right">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div x-ref="track" class="experience-track no-scrollbar -mx-4 flex gap-3 overflow-x-auto scroll-px-3 px-3 pb-5 sm:mx-0 sm:gap-4 sm:scroll-px-0 sm:px-0" role="region" aria-label="Browse event categories">
                    @foreach($categories as $category)
                        <a href="{{ route('events.index', ['category' => $category['slug']]) }}" class="experience-card group relative flex aspect-square w-[60vw] max-w-[168px] shrink-0 flex-col items-center justify-center rounded-[28px] bg-[#493126] p-3 text-center text-[#FFFCF6] shadow-[0_12px_30px_-24px_rgba(54,34,21,0.55)] transition duration-200 hover:bg-[#5A3D2D] hover:shadow-[0_18px_38px_-24px_rgba(54,34,21,0.62)]">
                            <span class="mb-2 flex h-10 w-10 items-center justify-center rounded-2xl bg-[#F3E9DA] p-2 shadow-[0_3px_0_#D2C1AC]">
                                <img src="{{ asset('assets/svg/'.$category['icon']) }}" alt="" aria-hidden="true" loading="lazy" decoding="async" class="h-full w-full object-contain">
                            </span>
                            <h3 class="text-sm font-extrabold text-white sm:text-base">{{ $category['label'] }}</h3>
                            <p class="mt-1 text-[11px] leading-4 text-white/65 sm:text-xs">{{ $category['description'] }}</p>
                            <span class="absolute right-3 top-3 text-sm text-white/50 transition group-hover:translate-x-0.5 group-hover:text-white/85" aria-hidden="true">&rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 pb-16 pt-4 sm:px-6 lg:px-8" aria-labelledby="how-it-works-title">
            <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] lg:items-end lg:gap-8">
                <div>
                    <p class="mb-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#A56F45]">Less planning stress, more good stories</p>
                    <h2 id="how-it-works-title" class="text-2xl font-extrabold tracking-tight text-[#38251B] sm:text-3xl">A better way to make plans.</h2>
                </div>
                <p class="max-w-xl text-sm leading-7 text-[#75675B] lg:justify-self-end lg:text-right">
                    From finding something new to getting through the door,<br class="hidden lg:block">
                    OTicket keeps the important bits simple.
                </p>
            </div>

            <div class="mt-7 grid gap-4 sm:grid-cols-3">
                <article class="group rounded-[24px] border border-[#D9C6AC] bg-[#E8DDCA] p-5 shadow-[0_6px_0_#CBB69B,0_18px_30px_-20px_rgba(54,34,21,0.5)] transition duration-200 hover:-translate-y-1 hover:shadow-[0_9px_0_#CBB69B,0_22px_34px_-20px_rgba(54,34,21,0.55)] active:translate-y-1 active:shadow-[0_3px_0_#CBB69B] sm:rounded-[28px] sm:p-6">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F3E9DA] text-[#8B6242] shadow-[0_3px_0_#D2C1AC]">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 4.5 4.5M10.8 7.5v.1m0 6.4v.1"/></svg>
                    </span>
                    <h3 class="mt-5 text-base font-extrabold text-[#38251B]">Discover</h3>
                    <p class="mt-2 text-sm leading-6 text-[#75675B]">Find the shows, festivals, journeys, and local experiences people are talking about.</p>
                </article>
                <article class="group rounded-[24px] border border-[#D9C6AC] bg-[#E8DDCA] p-5 shadow-[0_6px_0_#CBB69B,0_18px_30px_-20px_rgba(54,34,21,0.5)] transition duration-200 hover:-translate-y-1 hover:shadow-[0_9px_0_#CBB69B,0_22px_34px_-20px_rgba(54,34,21,0.55)] active:translate-y-1 active:shadow-[0_3px_0_#CBB69B] sm:rounded-[28px] sm:p-6">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F3E9DA] text-[#8B6242] shadow-[0_3px_0_#D2C1AC]">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linejoin="round" d="M4 7.5A2.5 2.5 0 0 0 6.5 5h11A2.5 2.5 0 0 0 20 7.5v9a2.5 2.5 0 0 0-2.5 2.5h-11A2.5 2.5 0 0 0 4 16.5z"/><path stroke-linecap="round" stroke-dasharray="1.5 2.5" d="M15 6v12"/></svg>
                    </span>
                    <h3 class="mt-5 text-base font-extrabold text-[#38251B]">Book simply</h3>
                    <p class="mt-2 text-sm leading-6 text-[#75675B]">Choose what you love, add your details, and pay with mobile money — no account needed.</p>
                </article>
                <article class="group rounded-[24px] border border-[#D9C6AC] bg-[#E8DDCA] p-5 shadow-[0_6px_0_#CBB69B,0_18px_30px_-20px_rgba(54,34,21,0.5)] transition duration-200 hover:-translate-y-1 hover:shadow-[0_9px_0_#CBB69B,0_22px_34px_-20px_rgba(54,34,21,0.55)] active:translate-y-1 active:shadow-[0_3px_0_#CBB69B] sm:rounded-[28px] sm:p-6">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F3E9DA] text-[#8B6242] shadow-[0_3px_0_#D2C1AC]">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6.5h16v11H4zM4.5 7l7.5 5.5L19.5 7"/><path stroke-linecap="round" stroke-linejoin="round" d="m15.5 17 2 2 3.5-4"/></svg>
                    </span>
                    <h3 class="mt-5 text-base font-extrabold text-[#38251B]">Stay in the moment</h3>
                    <p class="mt-2 text-sm leading-6 text-[#75675B]">Your confirmation and ticket details arrive by email, ready when it’s time to go.</p>
                </article>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
            @php
                $sellUrl = auth()->check() && auth()->user()->organizer
                    ? route('organizer.events.create')
                    : route('seller-applications.create');
            @endphp
            <div class="overflow-hidden rounded-[32px] bg-[#493126] px-6 py-9 text-[#FFFCF6] shadow-[0_24px_60px_-36px_rgba(54,34,21,0.62)] sm:px-10 sm:py-11 lg:flex lg:items-center lg:justify-between lg:gap-10">
                <div class="max-w-2xl">
                    <p class="mb-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#D8B990]">For the people who bring us together</p>
                    <h2 class="text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl">Got something worth sharing?</h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-[#E8DDCA]">Apply to sell with OTicket and bring your next event or experience to more people.</p>
                </div>
                <a href="{{ $sellUrl }}" class="btn-primary btn-paper mt-6 lg:mt-0">
                    Sell with OTicket <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </section>
    </x-layouts.app>
