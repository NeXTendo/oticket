<x-layouts.app :title="$event->name" :metaDescription="Str::limit($event->description, 160)">
    @if($isOwnEvent)
        <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 rounded-2xl bg-[#493126] px-4 py-3 text-xs font-semibold text-[#FFFCF6] sm:flex-row sm:items-center sm:justify-between">
                <span class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-[#D9AD7A]"></span>
                    <span><strong>Organizer Preview Mode:</strong> this is how guests see your event.</span>
                </span>
                <a href="{{ route('organizer.events.show', $event) }}" class="font-bold text-[#F0D8B8] hover:text-white">
                    Back to event management <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    @endif

    <div class="mx-auto max-w-7xl px-3 pb-16 pt-4 sm:px-6 sm:pt-6 lg:px-8">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-4 px-1">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-bold text-[#75675B] transition hover:bg-[#EFE6D9] hover:text-[#38251B]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
                    </svg>
                    Explore
                </a>
                @if($event->series && ($event->series->isPublished() || $isOwnEvent))
                    <a href="{{ route('series.show', $event->series->slug) }}" class="inline-flex items-center gap-1.5 rounded-full border border-[#E8DDCA] bg-[#FFFCF6] px-3.5 py-1.5 text-xs font-bold text-[#493126] transition hover:bg-[#F3E9DA]">
                        <span>{{ $event->series->title }}</span>
                        <span class="text-[#A56F45]">· All dates &rarr;</span>
                    </a>
                @endif
            </div>
            <div class="hidden items-center gap-2 text-xs font-semibold text-[#9A8877] sm:flex">
                <span class="text-[#493126]">Choose a pass</span>
                <span aria-hidden="true">·</span>
                <span>Confirm details</span>
                <span aria-hidden="true">·</span>
                <span>Enjoy the moment</span>
            </div>
        </div>

        <section class="relative isolate min-h-[440px] overflow-hidden rounded-[30px] rounded-b-[48px] bg-[#38251B] shadow-[0_28px_65px_-36px_rgba(54,34,21,0.6)] sm:min-h-[560px] sm:rounded-[40px] sm:rounded-b-[64px]">
            @if($event->cover_image_path)
                <img src="{{ $event->cover_image_path }}" alt="" class="absolute inset-0 h-full w-full object-cover">
            @else
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_#A56F45,_#38251B_68%)]"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-[#1D1510]/95 via-[#241912]/55 to-[#241912]/15"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#241912]/35 via-transparent to-transparent"></div>

            <div class="relative z-10 flex min-h-[440px] flex-col justify-end px-5 pb-9 pt-20 text-[#FFFCF6] sm:min-h-[560px] sm:px-10 sm:pb-12 lg:px-16">
                <div class="mb-4 flex flex-wrap items-center gap-2">
                    <span class="rounded-full border border-white/25 bg-white/15 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-white backdrop-blur-md sm:text-xs">
                        {{ $event->category_label }}
                    </span>
                    <span class="text-xs font-semibold text-white/80 sm:text-sm">
                        {{ $event->starts_at->format('D, j M Y') }}
                    </span>
                </div>
                <h1 class="max-w-4xl text-[clamp(2.5rem,8vw,5.75rem)] font-extrabold leading-[0.98] tracking-[-0.055em] text-white">
                    {{ $event->name }}
                </h1>
                <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm font-semibold text-white/80">
                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-[#E4C9A6]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0Z"/>
                        </svg>
                        {{ $event->starts_at->format('H:i') }} CAT
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-[#E4C9A6]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0Z"/>
                        </svg>
                        {{ $event->venue_name }}
                    </span>
                </div>
                <a href="#ticket-options" class="btn-primary btn-paper mt-7 w-fit">
                    Choose your pass <span aria-hidden="true">&darr;</span>
                </a>
            </div>
        </section>

        <div class="mt-8 grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">
            <section class="order-2 space-y-6 lg:order-1 lg:col-span-7" aria-label="Experience details">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-[24px] border border-[#E8DDCA] bg-[#FFFCF6] p-5 shadow-[0_14px_35px_-28px_rgba(54,34,21,0.42)]">
                        <p class="mb-3 text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#A56F45]">When</p>
                        <p class="text-base font-extrabold text-[#38251B]">{{ $event->starts_at->format('l, d F Y') }}</p>
                        <p class="mt-1 text-sm text-[#8F7F6F]">
                            Starts {{ $event->starts_at->format('H:i') }} CAT
                            @if($event->ends_at)
                                <span class="px-1">·</span> Ends {{ $event->ends_at->format('H:i') }}
                            @endif
                        </p>
                    </div>
                    <div class="rounded-[24px] border border-[#E8DDCA] bg-[#FFFCF6] p-5 shadow-[0_14px_35px_-28px_rgba(54,34,21,0.42)]">
                        <p class="mb-3 text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#A56F45]">Where</p>
                        <p class="text-base font-extrabold text-[#38251B]">{{ $event->venue_name }}</p>
                        <p class="mt-1 text-sm text-[#8F7F6F]">{{ $event->venue_address ?? 'Zambia' }}</p>
                    </div>
                </div>

                <div class="rounded-[26px] border border-[#E8DDCA] bg-[#FFFCF6] p-5 shadow-[0_14px_35px_-28px_rgba(54,34,21,0.42)] sm:p-7">
                    <div class="flex items-center justify-between gap-4 border-b border-dashed border-[#E8DDCA] pb-4">
                        <div>
                            <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#A56F45]">Hosted by</p>
                            <h2 class="mt-1 text-lg font-extrabold text-[#38251B]">{{ $event->organizer->name ?? 'Verified Partner' }}</h2>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#EEF2E8] px-3 py-1.5 text-xs font-bold text-[#52633C]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                            </svg>
                            Verified
                        </span>
                    </div>
                    @if($event->description)
                        <div class="pt-5">
                            <h3 class="text-sm font-extrabold text-[#38251B]">The experience</h3>
                            <p class="mt-2 text-sm leading-7 text-[#75675B]">{{ $event->description }}</p>
                        </div>
                    @endif
                </div>

                <div class="rounded-[24px] border border-dashed border-[#CDB99F] bg-[#F3E9DA] p-5">
                    <h2 class="text-sm font-extrabold text-[#493126]">Your pass, ready when you are</h2>
                    <ul class="mt-3 space-y-2 text-sm leading-relaxed text-[#75675B]">
                        <li class="flex gap-2"><span class="text-[#A56F45]">✓</span> Your digital QR ticket arrives after payment confirmation.</li>
                        <li class="flex gap-2"><span class="text-[#A56F45]">✓</span> Show it on your phone or bring a printed copy.</li>
                        <li class="flex gap-2"><span class="text-[#A56F45]">✓</span> Each ticket admits one person and is scanned once.</li>
                    </ul>
                </div>
            </section>

            <aside id="ticket-options" class="order-1 scroll-mt-24 lg:order-2 lg:col-span-5 lg:col-start-8">
                @if($event->organizer?->commission_rate === null)
                    <div class="rounded-[30px] border border-[#E8DDCA] bg-[#FFFCF6] p-6 shadow-[0_24px_70px_-35px_rgba(54,34,21,0.5)]">
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#A56F45]">Seller setup</p>
                        <h2 class="mt-2 text-xl font-extrabold tracking-tight text-[#38251B]">Tickets are not on sale yet</h2>
                        <p class="mt-2 text-sm leading-6 text-[#75675B]">This seller's ticket sales will open once OTicket completes its pricing setup.</p>
                    </div>
                @else
                    <div class="lg:sticky lg:top-24">
                        <livewire:ticket-selector :event="$event" />
                    </div>
                @endif
            </aside>
        </div>
    </div>
</x-layouts.app>
