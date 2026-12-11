@props(['events'])

<section class="home-hero-upcoming relative z-10 mx-auto mt-6 w-full max-w-7xl px-4 pb-2 sm:mt-8 sm:px-6 lg:px-8" aria-labelledby="trending-title">
    <div class="mx-auto w-full max-w-[760px]">
        <div class="mb-4 flex items-end justify-between gap-4">
            <h2 id="trending-title" class="text-lg font-extrabold tracking-tight text-white sm:text-xl">Currently trending</h2>
            <a href="{{ route('events.index') }}" class="inline-flex shrink-0 items-center rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-bold text-white shadow-[0_3px_0_rgba(20,12,8,0.3)] backdrop-blur-md transition hover:bg-white/20">
                See all <span class="ml-1" aria-hidden="true">&rarr;</span>
            </a>
        </div>

        @if($events->isNotEmpty())
            <div data-featured-count="{{ $events->count() }}" class="experience-track no-scrollbar featured-events-track flex flex-wrap justify-center gap-4 pb-5 sm:gap-5">
                @foreach($events as $event)
                    <a href="{{ $event->discovery_url }}" class="experience-card featured-event-card group relative block aspect-square w-[76vw] max-w-[240px] shrink-0 overflow-hidden rounded-[28px] bg-[#E8DDCA] shadow-[0_8px_20px_-18px_rgba(20,12,8,0.28)]">
                        @if($event->cover_image_path)
                            <img src="{{ $event->cover_image_path }}" alt="{{ $event->name }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
                        @else
                            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_#C49B72,_#493126_75%)]"></div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1D1510]/95 via-[#241912]/15 to-[#241912]/10"></div>
                        <div class="absolute left-3 right-3 top-3 flex items-center justify-between gap-2">
                            <span class="rounded-full border border-white/25 bg-[#241912]/35 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.1em] text-white backdrop-blur-md">{{ $event->category_label }}</span>
                            <span class="rounded-full bg-[#FFFCF6] px-2.5 py-1 text-[10px] font-extrabold text-[#493126]">{{ $event->discovery_date_badge }}</span>
                        </div>
                        <div class="absolute inset-x-0 bottom-0 p-4 text-white sm:p-5">
                            <p class="mb-1.5 truncate text-[11px] font-semibold text-white/75">{{ $event->venue_name }}</p>
                            <h3 class="line-clamp-2 text-base font-extrabold leading-tight tracking-tight sm:text-lg">{{ $event->name }}</h3>
                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-white/25 pt-3">
                                <span class="text-[11px] font-semibold text-white/75">{{ $event instanceof \App\Models\EventSeries ? 'See all dates' : 'See event details' }}</span>
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/30 bg-white/15 text-lg text-white backdrop-blur transition group-hover:translate-x-1 group-hover:bg-white/25" aria-hidden="true">&rarr;</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="rounded-[26px] border border-dashed border-white/25 bg-white/10 px-5 py-8 text-center backdrop-blur-md">
                <p class="text-lg font-bold text-white">The calendar is getting ready.</p>
                <p class="mt-2 text-sm text-white/70">Check back soon for new things to do around Zambia.</p>
            </div>
        @endif
    </div>
</section>
