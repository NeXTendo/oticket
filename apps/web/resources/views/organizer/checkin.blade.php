<x-layouts.organizer title="Check-in Stations">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">Gate Check-in Stations</h1>
            <p class="text-xs text-[#6F6D68] mt-1">
                Select an upcoming or live event below to launch its ticket validation and entry terminal.
            </p>
        </div>
    </div>

    @if($events->isEmpty())
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-12 text-center">
            <div class="w-12 h-12 rounded-full bg-[#F1EBE1] flex items-center justify-center mx-auto mb-4 text-[#6F6D68]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-[#1F1F1D]">No active or upcoming events</h3>
            <p class="text-xs text-[#6F6D68] mt-1 max-w-sm mx-auto">
                Only published events scheduled for the future or currently taking place appear here for gate operations.
            </p>
            <a href="{{ route('organizer.events.create') }}"
               class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-lg bg-[#1F1F1D] text-[#FAF9F5] text-xs font-bold hover:bg-[#3A3A38] transition-colors">
                Create an Event
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
                <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden flex flex-col hover:border-[#1F1F1D] transition-colors">
                    @if($event->cover_image_path)
                        <div class="aspect-[16/9] w-full bg-[#FAF9F5] overflow-hidden border-b border-[#D9D3C9]">
                            <img src="{{ $event->cover_image_path }}" class="w-full h-full object-cover" alt="{{ $event->name }}">
                        </div>
                    @endif
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#6F6D68]">{{ $event->category_label }}</span>
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-[#3F6B4A]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#3F6B4A] animate-pulse"></span>Live
                                </span>
                            </div>
                            <h3 class="text-base font-extrabold text-[#1F1F1D] tracking-tight line-clamp-1">{{ $event->name }}</h3>
                            <div class="text-xs text-[#6F6D68] mt-1">
                                <div>{{ $event->starts_at->format('D, d M Y · H:i') }} CAT</div>
                                <div class="truncate mt-0.5">{{ $event->venue_name }}</div>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-[#D9D3C9] flex items-center justify-between">
                            <span class="text-xs text-[#6F6D68]">Gate Scanner</span>
                            <a href="{{ route('organizer.events.checkin', $event) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#1F1F1D] text-[#FAF9F5] text-xs font-bold hover:bg-[#3A3A38] transition-colors">
                                <span>Open Station</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
</x-layouts.organizer>
